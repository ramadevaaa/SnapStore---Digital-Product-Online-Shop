<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('variants');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();
        $categories = Product::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        Log::info('AdminProductController@store requested', $request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => ['required', 'string', \Illuminate\Validation\Rule::in(\App\Models\Product::CATEGORIES)],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url' => 'nullable|string',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.price' => 'nullable|numeric|min:0',
        ], [
            'variants.*.name.required' => 'Nama varian tidak boleh kosong jika baris varian ditambahkan.',
            'variants.*.price.numeric' => 'Harga varian harus berupa angka.',
            'variants.*.price.min' => 'Harga varian tidak boleh minus.',
        ]);

        $imagePath = 'olshop/default-product.png'; // default image fallback

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Move to public/olshop
            $file->move(public_path('olshop'), $filename);
            $imagePath = 'olshop/' . $filename;
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $product = Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
        ]);

        // Save variants
        Log::info('AdminProductController store variants', ['has_variants' => $request->has('variants'), 'variants_data' => $request->input('variants')]);
        
        if ($request->has('variants') && is_array($request->input('variants'))) {
            foreach ($request->input('variants') as $variantData) {
                if (!empty($variantData['name'])) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'price' => $variantData['price'] ?: null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load('variants');
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        Log::info('AdminProductController@update requested', $request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => ['required', 'string', \Illuminate\Validation\Rule::in(\App\Models\Product::CATEGORIES)],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url' => 'nullable|string',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.price' => 'nullable|numeric|min:0',
        ], [
            'variants.*.name.required' => 'Nama varian tidak boleh kosong jika baris varian ditambahkan.',
            'variants.*.price.numeric' => 'Harga varian harus berupa angka.',
            'variants.*.price.min' => 'Harga varian tidak boleh minus.',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image_file')) {
            // Delete old file if it exists and is local (starts with olshop/ and is not a default)
            if ($product->image && File::exists(public_path($product->image)) && $product->image !== 'olshop/default-product.png' && !str_starts_with($product->image, 'http')) {
                File::delete(public_path($product->image));
            }

            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('olshop'), $filename);
            $imagePath = 'olshop/' . $filename;
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
        ]);

        // Sync variants: delete old variants and create new ones (simplest dynamic update)
        $product->variants()->delete();

        Log::info('AdminProductController update variants', ['has_variants' => $request->has('variants'), 'variants_data' => $request->input('variants')]);

        if ($request->has('variants') && is_array($request->input('variants'))) {
            foreach ($request->input('variants') as $variantData) {
                if (!empty($variantData['name'])) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'price' => $variantData['price'] ?: null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Delete image file if it exists
        if ($product->image && File::exists(public_path($product->image)) && $product->image !== 'olshop/default-product.png' && !str_starts_with($product->image, 'http')) {
            File::delete(public_path($product->image));
        }

        $product->delete(); // Cascading delete will handle variants and reviews if set up, or let's rely on Eloquent cascades

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
