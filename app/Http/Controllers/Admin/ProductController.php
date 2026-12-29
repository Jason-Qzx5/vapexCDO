<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['brand'].' '.$data['name']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['brand'].' '.$data['name'], $product->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'action' => ['required', 'in:add,minus,set'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        DB::transaction(function () use ($product, $data) {
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            if ($data['action'] === 'set') {
                $product->stock = $data['quantity'];
            } elseif ($data['action'] === 'add') {
                $product->stock = min(1000000, $product->stock + $data['quantity']);
            } else {
                $product->stock = max(0, $product->stock - $data['quantity']);
            }

            $product->save();
        });

        return redirect()->route('admin.products.index')->with('status', 'Stock updated.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:150'],
            'manufacturer' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'compliance_status' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'menthol_rating' => ['required', 'integer', 'min:0', 'max:6'],
            'flavor_rating' => ['required', 'integer', 'min:0', 'max:6'],
            'sweetness_rating' => ['required', 'integer', 'min:0', 'max:6'],
            'sensation_rating' => ['required', 'integer', 'min:0', 'max:6'],
            'recommendation' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'product';
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
