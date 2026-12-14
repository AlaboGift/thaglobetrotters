<?php

namespace App\Http\Controllers;

use App\Models\PastTrip;
use App\Models\PastTripPhoto;
use App\Services\GalleryPhotos;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class PastTripController extends Controller
{
    const MAX_PHOTOS = 30;  // in one upload
    const MAX_MB = 10;      // per photo

    public function __construct(private GalleryPhotos $gallery) {}

    // ---- Website

    public function gallery()
    {
        $trips = PastTrip::published()->with('cover', 'photos')->withCount('photos')
            ->orderByDesc('trip_date')->latest('id')->paginate(12);

        return view('landing.gallery', ['title' => 'Past trips', 'trips' => $trips]);
    }

    public function album($slug)
    {
        $trip = PastTrip::published()->with('photos')->where('slug', $slug)->firstOrFail();
        $others = PastTrip::published()->with('cover', 'photos')->whereKeyNot($trip->id)
            ->orderByDesc('trip_date')->latest('id')->limit(3)->get();

        return view('landing.album', ['title' => $trip->title, 'trip' => $trip, 'others' => $others]);
    }

    // ---- Admin

    public function index()
    {
        $trips = PastTrip::with('cover', 'photos')->withCount('photos')->orderByDesc('trip_date')->latest('id')->paginate(24);

        return view('admin.gallery.index', ['title' => 'Past trips gallery', 'trips' => $trips]);
    }

    public function create()
    {
        return $this->form(new PastTrip(['is_published' => true]), 'Add a past trip');
    }

    public function edit($id)
    {
        $trip = PastTrip::with('photos')->findOrFail($id);

        return $this->form($trip, 'Edit '.$trip->title);
    }

    public function store(Request $request)
    {
        $trip = PastTrip::create($this->validated($request) + ['slug' => $this->slug($request->title)]);

        return $this->savePhotos($request, $trip, 'Past trip added');
    }

    public function update(Request $request, $id)
    {
        $trip = PastTrip::findOrFail($id);
        $data = $this->validated($request);
        if ($data['title'] !== $trip->title) {
            $data['slug'] = $this->slug($data['title'], $trip->id);
        }
        $trip->update($data);

        return $this->savePhotos($request, $trip, 'Changes saved');
    }

    public function delete($id)
    {
        $trip = PastTrip::with('photos')->findOrFail($id);
        $trip->photos->each->deleteFiles();
        $trip->delete();
        Toastr::success('Past trip deleted');

        return redirect('admin/gallery');
    }

    public function cover($photoId)
    {
        $photo = PastTripPhoto::findOrFail($photoId);
        $photo->pastTrip->update(['cover_photo_id' => $photo->id]);
        Toastr::success('Cover photo changed');

        return back();
    }

    public function deletePhoto($photoId)
    {
        $photo = PastTripPhoto::findOrFail($photoId);
        $photo->deleteFiles();
        $photo->pastTrip()->where('cover_photo_id', $photo->id)->update(['cover_photo_id' => null]);
        $photo->delete();
        Toastr::success('Photo deleted');

        return back();
    }

    private function form(PastTrip $trip, string $title)
    {
        $maxMb = min(self::MAX_MB, (int) floor(UploadedFile::getMaxFilesize() / 1048576)) ?: 1;

        return view('admin.gallery.form', ['trip' => $trip, 'title' => $title, 'maxPhotos' => self::MAX_PHOTOS, 'maxMb' => $maxMb]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'place' => 'nullable|string|max:255',
            'trip_date' => 'nullable|date|before_or_equal:today',
            'description' => 'nullable|string|max:5000',
            'photos' => 'array|max:'.self::MAX_PHOTOS,
            'photos.*' => 'image|mimes:jpeg,png,webp,gif|max:'.(self::MAX_MB * 1024),
        ], [
            'photos.max' => 'Choose up to '.self::MAX_PHOTOS.' photos at a time.',
            'photos.*.image' => 'Each file must be a photo.',
            'photos.*.mimes' => 'Photos must be JPG, PNG, WEBP or GIF.',
            'photos.*.max' => 'Each photo must be '.self::MAX_MB.' MB or smaller.',
            'photos.*.uploaded' => 'A photo was too big for the server. Try fewer or smaller photos.',
            'trip_date.before_or_equal' => 'The date of a past trip cannot be in the future.',
        ]);

        unset($data['photos']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function savePhotos(Request $request, PastTrip $trip, string $message)
    {
        $failed = 0;
        foreach ($request->file('photos', []) as $file) {
            try {
                $this->gallery->add($trip, $file);
            } catch (\Throwable $e) {
                report($e);
                $failed++;
            }
        }

        $count = count($request->file('photos', []));
        if ($failed) {
            Toastr::warning("$message, but $failed photo(s) could not be saved. Try them again.");
        } else {
            Toastr::success($count ? "$message with $count new ".Str::plural('photo', $count) : $message);
        }

        return redirect("admin/gallery/edit/{$trip->id}");
    }

    private function slug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'trip';
        $slug = $base;
        for ($i = 2; PastTrip::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
