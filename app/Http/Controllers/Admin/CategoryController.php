<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $counts = DB::table('products')
            ->select('category_id', DB::raw('count(*) as total'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        return view('admin.categories', [
            'categories' => Category::orderBy('name')->get(),
            'counts' => $counts,
        ]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Category);
    }

    public function update(Request $request, Category $category)
    {
        return $this->save($request, $category);
    }

    public function destroy(Category $category)
    {
        if (DB::table('products')->where('category_id', $category->id)->exists()) {
            return back()->with('message', 'This category still has products.');
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return back()->with('message', 'Category deleted.');
    }

    private function save(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:100|unique:categories,name,' . $category->id,
            'image' => 'nullable|image|max:2048',
        ]);

        $data = ['name' => $request->name];

        if (Schema::hasColumn('categories', 'slug')) {
            $data['slug'] = Str::slug($request->name);
        }

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->forceFill($data)->save();

        return back()->with('message', 'Category saved.');
    }
}



