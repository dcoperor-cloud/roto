<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::withCount('products')->latest()->get();
        return view('admin.products', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name',
        ]);

        ProductCategory::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.products')->with('success', 'Category created successfully.');
    }

    public function update(Request $request, ProductCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.products')->with('success', 'Category updated successfully.');
    }

    public function destroy(ProductCategory $category)
    {
        $category->delete();

        return redirect()->route('admin.products')->with('success', 'Category deleted successfully.');
    }

    // --- Category Products ---

    public function categoryProducts(ProductCategory $category)
    {
        $products = $category->products()->latest()->get();
        return view('admin.category-products', compact('category', 'products'));
    }

    public function storeProduct(Request $request, ProductCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'small_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'specification_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'category_id' => $category->id,
            'name' => $request->name,
            'price' => $request->price,
            'mrp' => $request->mrp,
            'small_description' => $request->small_description,
            'description' => $request->description,
            'specification' => $request->specification,
            'is_new_arrival' => $request->has('is_new_arrival'),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
            $data['images'] = $imagePaths;
        }

        if ($request->hasFile('specification_image')) {
            $data['specification_image'] = $request->file('specification_image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.items', $category)->with('success', 'Product added successfully.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'small_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'specification_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'mrp' => $request->mrp,
            'small_description' => $request->small_description,
            'description' => $request->description,
            'specification' => $request->specification,
            'is_new_arrival' => $request->has('is_new_arrival'),
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('images')) {
            // Delete old images
            if ($product->images) {
                foreach ($product->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $imagePaths = [];
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
            $data['images'] = $imagePaths;
        }

        if ($request->hasFile('specification_image')) {
            if ($product->specification_image) {
                Storage::disk('public')->delete($product->specification_image);
            }
            $data['specification_image'] = $request->file('specification_image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.items', $product->category_id)->with('success', 'Product updated successfully.');
    }

    public function destroyProduct(Product $product)
    {
        $categoryId = $product->category_id;

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.items', $categoryId)->with('success', 'Product deleted successfully.');
    }

    public function toggleNewArrival(Product $product)
    {
        $product->update(['is_new_arrival' => !$product->is_new_arrival]);

        $status = $product->is_new_arrival ? 'marked as' : 'removed from';
        return redirect()->route('admin.products.items', $product->category_id)->with('success', "Product {$status} New Arrival.");
    }
}
