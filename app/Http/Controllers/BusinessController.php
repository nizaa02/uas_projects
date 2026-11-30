<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessController extends Controller
{
    // Menampilkan seluruh UMKM milik pengguna
    public function index()
    {
        $businesses = Business::where(
            'owner_user_id',
            Auth::id()
        )->latest()->get();

        return view('businesses.index', compact('businesses'));
    }

    // Menampilkan halaman tambah UMKM
    public function create()
    {
        return view('businesses.create');
    }

    // Menyimpan UMKM baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:150',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $validated['owner_user_id'] = Auth::id();

        Business::create($validated);

        return redirect()
            ->route('businesses.index')
            ->with('success', 'Data UMKM berhasil ditambahkan!');
    }

    // Menampilkan detail UMKM
    public function show(string $id)
    {
        $business = $this->findBusiness($id);

        return view('businesses.show', compact('business'));
    }

    // Menampilkan halaman edit UMKM
    public function edit(string $id)
    {
        $business = $this->findBusiness($id);

        return view('businesses.edit', compact('business'));
    }

    // Memperbarui data UMKM
    public function update(Request $request, string $id)
    {
        $business = $this->findBusiness($id);

        $validated = $request->validate([
            'business_name' => 'required|string|max:150',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $business->update($validated);

        return redirect()
            ->route('businesses.index')
            ->with('success', 'Data UMKM berhasil diperbarui!');
    }

    // Menghapus UMKM
    public function destroy(string $id)
    {
        $business = $this->findBusiness($id);

        $business->delete();

        return redirect()
            ->route('businesses.index')
            ->with('success', 'Data UMKM berhasil dihapus!');
    }

    // Memastikan UMKM hanya dapat diakses pemiliknya
    private function findBusiness(string $id)
    {
        return Business::where('owner_user_id', Auth::id())
            ->findOrFail($id);
    }
}
