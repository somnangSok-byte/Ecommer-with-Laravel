<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'បានបន្ថែមប្រភេទ');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);

        $payload = ['name' => $data['name']];
        if ($category->name !== $data['name']) {
            $payload['slug'] = $this->uniqueSlug($data['name'], $category->id);
        }

        $category->update($payload);

        return redirect()->route('admin.categories.index')->with('success', 'បានកែប្រែប្រភេទ');
    }

    public function destroy(Category $category)
    {
        // products មាន cascadeOnDelete → ត្រូវការពារកុំឲ្យលុបផលិតផលដោយចៃដន្យ
        if ($category->products()->exists()) {
            return back()->with('error', 'ប្រភេទនេះមានផលិតផល មិនអាចលុបបានទេ។ សូមផ្លាស់ប្តូរ ឬលុបផលិតផលជាមុនសិន។');
        }

        $category->delete();

        return back()->with('success', 'បានលុបប្រភេទ');
    }

    public function show() { abort(404); }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: Str::lower(Str::random(8));
        $slug = $base;
        $i = 1;

        while (Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}