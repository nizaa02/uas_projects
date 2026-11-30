<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function findBusiness($id)
    {
        return Business::where('id', $id)
            ->where('owner_user_id', Auth::id())
            ->firstOrFail();
    }

    private function findProduct($business, $productId)
    {
        return Product::where('id', $productId)
            ->where('business_id', $business->id)
            ->firstOrFail();
    }

    public function index($business)
    {
        $business = $this->findBusiness($business);

        $products = Product::with('category')
            ->where('business_id', $business->id)
            ->latest()
            ->get();

        return view('products.index', compact('business', 'products'));
    }

    public function create($business)
    {
        $business = $this->findBusiness($business);

        $categories = Category::where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        return view('products.create', compact('business', 'categories'));
    }

    public function store(Request $request, $business)
    {
        $business = $this->findBusiness($business);

        $validated = $request->validate([
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('business_id', $business->id),
            ],
            'name' => 'required|string|max:150',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'cost_price.required' => 'Harga modal wajib diisi.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
        ]);

        Product::create([
            'business_id' => $business->id,
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'stock' => $validated['stock'],
            'minimum_stock' => $validated['minimum_stock'],
        ]);

        return redirect()
            ->route('businesses.products.index', $business->id)
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($business, $product)
    {
        $business = $this->findBusiness($business);
        $product = $this->findProduct($business, $product);

        $categories = Category::where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        return view('products.edit', compact(
            'business',
            'product',
            'categories'
        ));
    }

    public function update(Request $request, $business, $product)
    {
        $business = $this->findBusiness($business);
        $product = $this->findProduct($business, $product);

        $validated = $request->validate([
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('business_id', $business->id),
            ],
            'name' => 'required|string|max:150',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()
            ->route('businesses.products.index', $business->id)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($business, $product)
    {
        $business = $this->findBusiness($business);
        $product = $this->findProduct($business, $product);

        $product->delete();

        return redirect()
            ->route('businesses.products.index', $business->id)
            ->with('success', 'Produk berhasil dihapus.');
    }
}
