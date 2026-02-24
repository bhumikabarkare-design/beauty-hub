<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;


class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with(['images','brand','category','subcategory']);

    // Search
    if ($request->search) {
        $query->where('name', 'like', '%'.$request->search.'%');
    }

    $products = $query->latest()->paginate(5);

    return view('admin.products.index', compact('products'));
}


   

public function create()
{
    $brands = Brand::all();
    $subcategories = SubCategory::all();

    return view('admin.products.create',
        compact('brands', 'subcategories')
    );
}


   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'brand_id' => 'required',
        'subcategory_id' => 'required',
        'stock' => 'required|numeric',
        'status' => 'required',
        'images' => 'nullable|array|max:3',
        'images.*' => 'nullable|mimes:jpg,jpeg,png,avif|max:2048'
    ]);

    // Get subcategory to extract category_id
    $subcategory = SubCategory::findOrFail($request->subcategory_id);

    $product = Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'brand_id' => $request->brand_id,
        'category_id' => $subcategory->category_id,
        'subcategory_id' => $request->subcategory_id,
        'stock' => $request->stock,
        'status' => $request->status
    ]);

    if ($request->hasFile('images')) {

        if (!file_exists(public_path('uploads/products'))) {
            mkdir(public_path('uploads/products'), 0777, true);
        }

        foreach ($request->file('images') as $image) {

            $imageName = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/products'), $imageName);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $imageName
            ]);
        }
    }

    return redirect()->route('admin.products.index')
            ->with('success', 'Product Added Successfully!');
}





    public function edit(Product $product)
    {
        $brands = Brand::all();
        $subcategories = SubCategory::all();
        
        return view('admin.products.edit', compact('product', 'brands', 'subcategories'));
    }

    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'brand_id' => 'required',
        'subcategory_id' => 'required',
        'stock' => 'required|numeric',
        'status' => 'required',
        'images' => 'nullable|array|max:3',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png,avif|max:2048'
    ]);

    // Get subcategory to extract category_id
    $subcategory = SubCategory::findOrFail($request->subcategory_id);

    // Update Product
    $product->update([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'brand_id' => $request->brand_id,
        'category_id' => $subcategory->category_id,
        'subcategory_id' => $request->subcategory_id,
        'stock' => $request->stock,
        'status' => $request->status
    ]);

    // Delete selected images
    if ($request->delete_images) {
        foreach ($request->delete_images as $imageId) {

            $image = ProductImage::find($imageId);

            if ($image) {
                unlink(public_path('uploads/products/'.$image->image));
                $image->delete();
            }
        }
    }

    // Add new images
    if ($request->hasFile('images')) {

        foreach ($request->file('images') as $file) {

            $imageName = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/products'), $imageName);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $imageName
            ]);
        }
    }

    return redirect()->route('admin.products.index')
        ->with('success', 'Product Updated Successfully!');
}



public function toggleStatus($id)
{
    $product = Product::findOrFail($id);
    $product->status = $product->status == 1 ? 0 : 1;
    $product->save();

    return response()->json([
        'success' => true,
        'status' => $product->status
    ]);
}

}
