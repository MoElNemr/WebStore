<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all('id' , 'name');
        $products = Product::paginate(15);
        return view('admin.products', compact('products', 'categories'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string',
            'price' => 'required',
            'stock' => 'required|int',
            'category_id' => 'required|int',
            'status' => 'required|in:active,inactive',
        ]);

        $product = new Product();
        $product->name = $request->input('name');
        $product->description = $request->input('description');
        $product->sku = $request->input('sku');
        $product->price = $request->input('price');
        $product->stock = $request->input('stock');
        $product->category_id = $request->input('category_id');
        $product->status = $request->input('status');

        if ($request->has('image_url')) {
            $request->validate([
                'image_url' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
            $destinationPath = 'images/products/';
            $filename = Str::replace(' ', '-',
                    Str::lower($product->name)).'-'.date('YmdHi').'.'.
                $request->file('image_url')->getClientOriginalExtension();
            @unlink(public_path('/storage/'.$product->image));
            $request['image_url']->move(public_path('storage/'.$destinationPath), $filename);
            $product->image_url = $destinationPath.$filename;
        }

        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'product' => $product,
            'redirect' => route('admin.products.index')
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string',
            'price' => 'required',
            'stock' => 'required|int',
            'category_id' => 'required|int',
            'status' => 'required|in:active,inactive',
        ]);

        $product->name = $request->input('name');
        $product->description = $request->input('description');
        $product->sku = $request->input('sku');
        $product->price = $request->input('price');
        $product->stock = $request->input('stock');
        $product->category_id = $request->input('category_id');
        $product->status = $request->input('status');

        if ($request->has('image_url')) {
            $request->validate([
                'image_url' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
            if($product->image_url){
                $imagePath = str_replace('storage/', 'public/', $product->image_url);
                if (Storage::exists($imagePath)) {
                    Storage::delete($imagePath);
                }
            }
            $destinationPath = 'images/category/';
            $filename = Str::replace(' ', '-',
                    Str::lower($product->name)).'-'.date('YmdHi').'.'.
                $request->file('image_url')->getClientOriginalExtension();
            @unlink(public_path('/storage/'.$product->image));
            $request['image_url']->move(public_path('storage/'.$destinationPath), $filename);
            $product->image_url = $destinationPath.$filename;
        }

        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'category' => $product,
            'redirect' => route('admin.products.index')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        // Delete associated image if exists
        if ($product->image) {
            $imagePath = str_replace('storage/', 'public/', $product->image);
            if (Storage::exists($imagePath)) {
            Storage::delete($imagePath);
            }
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully',
            'redirect' => route('admin.products.index')
        ]);
    }
}
