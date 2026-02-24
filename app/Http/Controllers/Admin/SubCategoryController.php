<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    public function index()
{
    $subcategories = SubCategory::with('category')->latest()->paginate(5); 
    return view('admin.subcategories.index', compact('subcategories'));
}

    public function create()
    {
        $categories = Category::latest()->get();
        return view('admin.subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required'
        ]);

        SubCategory::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.subcategories.index')
            ->with('success','SubCategory Added Successfully');
    }

    public function edit($id)
    {
        $subcategory = SubCategory::findOrFail($id);
        $categories = Category::all();

        return view('admin.subcategories.edit', compact('subcategory','categories'));
    }

    public function update(Request $request, $id)
    {
        $subcategory = SubCategory::findOrFail($id);

        $subcategory->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.subcategories.index')
            ->with('success','SubCategory Updated Successfully');
    }

    public function destroy($id)
    {
        SubCategory::findOrFail($id)->delete();

        return redirect()->route('admin.subcategories.index')
            ->with('success','SubCategory Deleted Successfully');
    }
}
