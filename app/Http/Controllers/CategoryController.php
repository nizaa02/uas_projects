<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan semua kategori milik UMKM
    public function index($business)
    {
        $business = $this->findBusiness($business);

        $categories = Category::where('business_id', $business->id)
            ->latest()
            ->get();

        return view('categories.index', compact(
            'business',
            'categories'
        ));
    }

    // Menampilkan halaman tambah kategori
    public function create($business)
    {
        $business = $this->findBusiness($business);

        return view('categories.create', compact('business'));
    }

    // Menyimpan kategori baru
    public function store(Request $request, $business)
    {
        $business = $this->findBusiness($business);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')
                    ->where('business_id', $business->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah tersedia.',
        ]);

        Category::create([
            'business_id' => $business->id,
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('businesses.categories.index', $business->id)
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan halaman edit kategori
    public function edit($business, $category)
    {
        $business = $this->findBusiness($business);
        $category = $this->findCategory($business, $category);

        return view('categories.edit', compact(
            'business',
            'category'
        ));
    }

    // Memperbarui kategori
    public function update(Request $request, $business, $category)
    {
        $business = $this->findBusiness($business);
        $category = $this->findCategory($business, $category);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')
                    ->where('business_id', $business->id)
                    ->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah tersedia.',
        ]);

        $category->update([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('businesses.categories.index', $business->id)
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy($business, $category)
    {
        $business = $this->findBusiness($business);
        $category = $this->findCategory($business, $category);

        $category->delete();

        return redirect()
            ->route('businesses.categories.index', $business->id)
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // Memastikan UMKM dimiliki oleh pengguna yang login
    private function findBusiness($id)
    {
        return Business::where('id', $id)
            ->where('owner_user_id', Auth::id())
            ->firstOrFail();
    }

    // Memastikan kategori berasal dari UMKM yang dipilih
    private function findCategory($business, $categoryId)
    {
        return Category::where('id', $categoryId)
            ->where('business_id', $business->id)
            ->firstOrFail();
    }
}
