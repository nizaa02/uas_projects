
@extends('layouts.app')

@section('title', 'Kategori Produk')
@section('page-heading', 'Kategori Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kategori Produk</h3>
        <p class="text-muted mb-0">
            Kelola kategori produk untuk {{ $business->business_name }}.
        </p>
    </div>

    <a href="{{ route('businesses.categories.create', $business->id) }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($categories->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-tags text-primary" style="font-size: 45px;"></i>
                <h5 class="mt-3">Belum Ada Kategori</h5>
                <p class="text-muted">
                    Tambahkan kategori untuk mengelompokkan produk UMKM.
                </p>
                <a href="{{ route('businesses.categories.create', $business->id) }}"
                   class="btn btn-primary">
                    Tambah Kategori
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">No.</th>
                            <th>Nama Kategori</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>
                                <td>
                                    <a href="{{ route('businesses.categories.edit', [$business->id, $category->id]) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('businesses.categories.destroy', [$business->id, $category->id]) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</div>

<div class="mt-3">
    <a href="{{ route('businesses.show', $business->id) }}"
       class="text-decoration-none">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Detail UMKM
    </a>
</div>

@endsection
