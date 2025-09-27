<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = category::paginate(15);

        $products = product::where('status', 'active')->get();
        return view('admin.category', compact('categories', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        $category = new category();
        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->code = $request->input('code');
        $category->status = $request->input('status');

        if ($request->has('image')) {
            $request->validate([
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
            $destinationPath = 'images/category/';
            $filename = Str::replace(' ', '-',
                    Str::lower($category->name)).'-'.date('YmdHi').'.'.
                $request->file('image')->getClientOriginalExtension();
            @unlink(public_path('/storage/'.$category->image));
            $request['image']->move(public_path('storage/'.$destinationPath), $filename);
            $category->image = $destinationPath.$filename;
        }

        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'category' => $category,
            'redirect' => route('admin.categories.index')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->code = $request->input('code');
        $category->status = $request->input('status');

        if ($request->has('image')) {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
            if($category->image){
                $imagePath = str_replace('storage/', 'public/', $category->image);
                if (Storage::exists($imagePath)) {
                    Storage::delete($imagePath);
                }
            }
            $destinationPath = 'images/category/';
            $filename = Str::replace(' ', '-',
                    Str::lower($category->name)).'-'.date('YmdHi').'.'.
                $request->file('image')->getClientOriginalExtension();
            @unlink(public_path('/storage/'.$category->image));
            $request['image']->move(public_path('storage/'.$destinationPath), $filename);
            $category->image = $destinationPath.$filename;
        }

        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'category' => $category,
            'redirect' => route('admin.categories.index')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        // Delete associated image if exists
        if ($category->image) {
            $imagePath = str_replace('storage/', 'public/', $category->image);
            if (Storage::exists($imagePath)) {
            Storage::delete($imagePath);
            }
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully',
            'redirect' => route('admin.categories.index')
        ]);
    }
}
