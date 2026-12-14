<?php

namespace App\Services;

use App\Models\PastTrip;
use App\Models\PastTripPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Saves a large copy (for viewing) and a small copy (for grids) of each photo.
 * Phone photos are turned the right way up, made smaller, and saved without
 * their hidden details (such as GPS location).
 */
class GalleryPhotos
{
    const FOLDER = 'uploads/gallery';
    const LARGE = 2000;
    const SMALL = 640;

    public function add(PastTrip $trip, UploadedFile $file): PastTripPhoto
    {
        $dir = public_path('assets/'.self::FOLDER);
        is_dir($dir) || mkdir($dir, 0755, true);
        $name = Str::random(40);

        try {
            [$path, $thumb, $width, $height] = $this->resize($file->getRealPath(), $dir, $name);
        } catch (\Throwable $e) {
            // If the server cannot resize it, keep the photo as it is.
            report($e);
            $path = self::FOLDER.'/'.$name.'.'.$file->extension();
            $file->move($dir, basename($path));
            $thumb = $path;
            $width = $height = null;
        }

        return $trip->photos()->create(compact('path', 'thumb', 'width', 'height'));
    }

    private function resize(string $source, string $dir, string $name): array
    {
        if (! function_exists('imagecreatefromstring')) {
            throw new \RuntimeException('GD is not installed');
        }

        ini_set('memory_limit', '512M');
        $image = @imagecreatefromstring(file_get_contents($source));
        if (! $image) {
            throw new \RuntimeException('Not a readable image');
        }

        $image = $this->turnUpright($image, $source);
        $out = [];
        foreach ([['', self::LARGE, 82], ['_s', self::SMALL, 78]] as [$suffix, $max, $quality]) {
            $copy = $this->shrink($image, $max);
            $file = "{$name}{$suffix}.jpg";
            imagejpeg($copy, "{$dir}/{$file}", $quality) || throw new \RuntimeException('Could not save the photo');
            $out[] = self::FOLDER.'/'.$file;
            if ($suffix === '') {
                $size = [imagesx($copy), imagesy($copy)];
            }
            if ($copy !== $image) {
                imagedestroy($copy);
            }
        }
        imagedestroy($image);

        return [$out[0], $out[1], ...$size];
    }

    private function shrink(\GdImage $image, int $max): \GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        // A white background, so see-through PNGs do not turn black.
        $copy = imagecreatetruecolor($nw, $nh);
        imagefill($copy, 0, 0, imagecolorallocate($copy, 255, 255, 255));
        imagecopyresampled($copy, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $copy;
    }

    private function turnUpright(\GdImage $image, string $source): \GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($source)['Orientation'] ?? 1) : 1;
        $turned = match ((int) $orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
        if ($turned !== $image) {
            imagedestroy($image);
        }

        return $turned;
    }
}
