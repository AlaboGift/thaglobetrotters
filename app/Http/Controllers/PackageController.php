<?php

namespace App\Http\Controllers;
use App\Enums\CategoryType;
use App\Enums\Pagination;
use App\Enums\Status;
use App\Models\General\Category;
use App\Models\Package;
use App\Services\ImageService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{

    protected $imageService;

    public function __construct(
        ImageService $imageService
    )
    {
        $this->imageService = $imageService;
    }

    public function index(Request $request)
    {
        $title = trim(ucwords(strtolower($request->type.' Packages')));
        $layout = Session::get('layout', 'grid');
        $pagination = $layout == 'grid' ? Pagination::CARD : Pagination::TABLE;
        $seachQuery = $request->search ? "%$request->search%" : '%%';
        $type = $request->type;
        $packages = Package::with('images', 'category')->latest('id')
            ->where('name', 'like', $seachQuery)
            ->when(request('type'), function ($query, $type) {
                return $query->where('category_type', $type);
            })->dateFilter()
            ->statusFilter()
            ->paginate($pagination)->withQueryString();

        return view('admin.packages.index', compact('packages', 'title', 'layout'));
    }

    public function create(Request $request)
    {
        $package = new Package(['category_type' => in_array($request->type, CategoryType::getValues()) ? $request->type : null]);

        return view('admin.packages.form', ['title' => 'Create a package', 'package' => $package, 'categories' => $this->categoryTree()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $package = DB::transaction(function () use ($request, $data) {
            $package = Package::create($this->columns($data) + [
                'slug' => $this->uniqueSlug($data['title']),
                'status' => $request->action === 'publish' ? Status::ACTIVE : Status::INACTIVE,
            ]);
            $this->saveStops($package, $data);

            return $package;
        });

        return $this->finish($request, $package, $request->action === 'publish' ? 'Package published' : 'Draft saved');
    }

    public function edit($id)
    {
        $package = Package::with('images', 'itineraries')->findOrFail($id);

        return view('admin.packages.form', ['title' => 'Edit '.$package->name, 'package' => $package, 'categories' => $this->categoryTree()]);
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        $data = $this->validated($request);
        DB::transaction(function () use ($request, $data, $package) {
            $columns = $this->columns($data, $package);
            if ($package->name !== $data['title']) {
                $columns['slug'] = $this->uniqueSlug($data['title'], $package->id);
            }
            if ($request->action === 'publish') {
                $columns['status'] = Status::ACTIVE;
            }
            $package->update($columns);
            $package->itineraries()->delete();
            $this->saveStops($package, $data);
        });

        return $this->finish($request, $package, $request->action === 'publish' ? 'Package published' : 'Changes saved');
    }

    private function categoryTree()
    {
        return Category::whereNull('parent_id')->with(['subCategories' => fn ($q) => $q->orderBy('name')])->orderBy('name')->get()
            ->map(fn ($c) => [
                'id' => $c->id, 'name' => $c->name, 'type' => $c->category_type,
                'subs' => $c->subCategories->map(fn ($s) => ['id' => $s->id, 'name' => $s->name])->values(),
            ]);
    }

    private function validated(Request $request): array
    {
        $type = $request->category_type;

        return $request->validate([
            'title' => 'required|string|max:255',
            'category_type' => ['required', Rule::in(CategoryType::getValues())],
            // Curated trips can use any category. Other trips must match the trip type.
            'category' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('parent_id')
                ->when($type !== CategoryType::CURATED, fn ($rule) => $rule->where('category_type', $type))],
            'sub_category' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('parent_id', (int) $request->category)],
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'included' => 'nullable|string',
            'excluded' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start' => 'required|string|max:255',
            'end' => 'required|string|max:255',
            'titles' => 'nullable|array|list|max:60',
            'titles.*' => 'nullable|string|max:255|required_with:descriptions.*',
            'descriptions' => 'nullable|array|list|size:'.count((array) $request->titles),
            'descriptions.*' => 'nullable|string|max:2000',
            'photos' => 'nullable|array|max:10',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ], [
            'category.exists' => 'Choose a category that matches the trip type.',
            'sub_category.exists' => 'Choose a sub-category that belongs to the category.',
            'titles.*.required_with' => 'Each stop needs a name.',
            'photos.*.max' => 'Each photo must be 4 MB or smaller.',
        ], ['category_type' => 'trip type', 'start' => 'start place', 'end' => 'end place', 'photos.*' => 'photo']);
    }

    private function columns(array $data, ?Package $package = null): array
    {
        return [
            'name' => $data['title'],
            'category_type' => $data['category_type'],
            'category_id' => $data['category'],
            'sub_category_id' => $data['sub_category'] ?? null,
            'price' => $data['price'],
            'description' => $data['description'],
            // These columns do not allow NULL.
            'included' => $data['included'] ?? '',
            'excluded' => $data['excluded'] ?? '',
            'in_between' => $package->in_between ?? '',
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'start' => $data['start'],
            'end' => $data['end'],
        ];
    }

    private function saveStops(Package $package, array $data): void
    {
        foreach ($data['titles'] ?? [] as $i => $title) {
            if (filled($title)) {
                $package->itineraries()->create(['title' => $title, 'description' => $data['descriptions'][$i] ?? '']);
            }
        }
    }

    private function finish(Request $request, Package $package, string $message)
    {
        $failed = 0;
        foreach ($request->file('photos', []) as $photo) {
            try {
                $this->imageService->imageHandler($package, $photo);
            } catch (\Throwable $e) {
                report($e);
                $failed++;
            }
        }
        $failed ? Toastr::warning("$message, but $failed photo(s) could not be saved. Try them again.") : Toastr::success($message);

        return redirect($failed ? "admin/packages/edit/{$package->id}" : 'admin/packages');
    }

    public function delete($id)
    {
        $package = Package::find($id);

        if(!$package){
            Toastr::error('Package not found');
            return back();
        }

        if ($package->bookings()->exists()) {
            Toastr::error('This package has bookings. Unpublish it instead.');
            return back();
        }

        foreach ($package->images as $image) {
            $this->imageService->deleteFile($image->id);
        }
        $package->itineraries()->delete();
        $package->reviews()->delete();
        $package->delete();
        Toastr::success('Package deleted successfully');
        return redirect()->back();
    }

    public function publish($id){
        $package = Package::find($id);

        if(!$package){
            Toastr::error('Package not found');
            return back();
        }

        $actioned = 'published';
        $status = Status::ACTIVE;

        if($package->status == Status::ACTIVE){
            $actioned = 'unpublished';
            $status = Status::INACTIVE;
        }

        $package->update(['status' => $status]);
        Toastr::success("Package $actioned successfully");
        return redirect()->back();
    }

    public function images($id)
    {
        $package = Package::findOrFail($id);
        $title = ucwords(strtolower($package->name)). " : Images";
        return view('admin.packages.images', compact('package', 'title'));
    }

    public function updateImages(Request $request, $id)
    {
        // validate that fileInput is an image
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $package = Package::findOrFail($id);
        $this->imageService->imageHandler($package, $request->file('file'));
        Toastr::success('Image uploaded successfully');
        return back();
    }

    public function deleteImage($id)
    {
        $this->imageService->deleteFile($id);
        Toastr::success('Image deleted successfully');
        return back();
    }


    public function defaultImage($id)
    {
        $this->imageService->default($id);
        Toastr::success('Image set as default successfully');
        return back();
    }

    public function setLayout($type)
    {
        Session::put('layout', $type);
        Toastr::success("Layout switched to {$type} successfully");
        return back();
    }

    private function uniqueSlug($title, $ignoreId = null)
    {
        // "custom" is taken by the custom request page.
        $base = Str::slug($title) ?: 'package';
        $slug = $base;
        $n = 2;

        while ($slug === 'custom' || Package::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
