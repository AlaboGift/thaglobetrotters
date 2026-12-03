<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Enums\Status;
use App\Models\General\Category;
use App\Models\Package;
use App\Services\ImageService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Handles categories (Africa) and the sub-categories inside them (Kenya Trips).
 */
class CategoryController extends Controller
{
    public function index()
    {
        $title = 'Categories';
        $categories = Category::whereNull('parent_id')->with(['subCategories' => fn ($q) => $q->orderBy('name')])->orderBy('name')->get()->groupBy('category_type');
        $counts = Package::selectRaw('category_id, COUNT(*) as total')->groupBy('category_id')->pluck('total', 'category_id');
        $subCounts = Package::selectRaw('sub_category_id, COUNT(*) as total')->whereNotNull('sub_category_id')->groupBy('sub_category_id')->pluck('total', 'sub_category_id');

        return view('admin.categories.index', compact('title', 'categories', 'counts', 'subCounts'));
    }

    public function create(Request $request)
    {
        $parent = $request->parent ? Category::whereNull('parent_id')->findOrFail($request->parent) : null;
        $category = new Category([
            'parent_id' => $parent?->id,
            'status' => Status::ACTIVE,
            'category_type' => in_array($request->type, CategoryType::selectables()) ? $request->type : null,
        ]);

        return $this->form($category, $parent ? "Add a sub-category to {$parent->name}" : 'Add a category');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return $this->form($category, "Edit {$category->name}");
    }

    private function form(Category $category, string $title)
    {
        $parents = Category::whereNull('parent_id')->orderBy('category_type')->orderBy('name')->get();

        return view('admin.categories.form', compact('category', 'title', 'parents'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $category = $this->save(new Category(), $data, $request);
        Toastr::success("{$category->name} added");

        return redirect('admin/categories');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $this->save($category, $this->validated($request, $category), $request);
        Toastr::success("{$category->name} saved");

        return redirect('admin/categories');
    }

    // Used by the pop-up on the package form.
    public function quick(Request $request)
    {
        $category = $this->save(new Category(), $this->validated($request), $request);

        return response()->json(['id' => $category->id, 'name' => $category->name, 'type' => $category->category_type, 'parent_id' => $category->parent_id]);
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        // An existing category stays a category, and a sub-category stays a sub-category.
        $isSub = $category ? $category->parent_id !== null : $request->filled('parent_id');
        $parentId = $isSub ? (int) $request->parent_id : null;

        $unique = Rule::unique('categories', 'name')->ignore($category?->id);
        $unique = $isSub ? $unique->where('parent_id', $parentId) : $unique->whereNull('parent_id');

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $unique],
            'parent_id' => $isSub ? ['required', Rule::exists('categories', 'id')->whereNull('parent_id')] : 'exclude',
            'category_type' => $isSub ? 'exclude' : ['required', Rule::in(CategoryType::selectables())],
            'description' => 'nullable|string|max:5000',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:4096',
        ], ['name.unique' => 'This name is already used.'], ['category_type' => 'trip type', 'parent_id' => 'category']);
    }

    private function save(Category $category, array $data, Request $request): Category
    {
        return DB::transaction(function () use ($category, $data, $request) {
            unset($data['photo']);
            if (isset($data['parent_id'])) {
                $data['category_type'] = Category::findOrFail($data['parent_id'])->category_type;
            }
            // Keep the web address the same unless the name changed.
            if ($category->name !== $data['name']) {
                $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
            }
            if ($request->has('settings')) {
                $data['status'] = $request->boolean('visible') ? Status::ACTIVE : Status::INACTIVE;
                $data['top_destination'] = $request->boolean('top_destination');
            }
            if ($request->hasFile('photo')) {
                $data['image_url'] = ImageService::store($request->file('photo'));
            }
            $movedFrom = $category->exists && isset($data['parent_id']) && (int) $category->parent_id !== (int) $data['parent_id'];
            $category->fill($data)->save();

            if (! isset($data['parent_id'])) {
                // Sub-categories and packages follow their category's trip type.
                $category->subCategories()->update(['category_type' => $category->category_type]);
                Package::where('category_id', $category->id)->where('category_type', '!=', CategoryType::CURATED)
                    ->update(['category_type' => $category->category_type]);
            } elseif ($movedFrom) {
                Package::where('sub_category_id', $category->id)->update(['category_id' => $category->parent_id]);
                Package::where('sub_category_id', $category->id)->where('category_type', '!=', CategoryType::CURATED)
                    ->update(['category_type' => $category->category_type]);
            }

            return $category;
        });
    }

    private function uniqueSlug(string $name, $ignoreId): string
    {
        $base = Str::slug($name) ?: 'category';
        for ($slug = $base, $n = 2; Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists(); $n++) {
            $slug = "$base-$n";
        }

        return $slug;
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);

        if (Package::where('category_id', $id)->orWhere('sub_category_id', $id)->exists()) {
            Toastr::error('Move or delete the packages inside it first.');
        } elseif ($category->subCategories()->exists()) {
            Toastr::error('Delete the sub-categories inside it first.');
        } else {
            $category->delete();
            Toastr::success("{$category->name} deleted");
        }

        return redirect('admin/categories');
    }
}
