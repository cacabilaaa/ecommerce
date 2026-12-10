@extends('layouts.app')

@section('content')
    <h1>Daftar Produk</h1>

    <!-- PERBAIKAN 1: Menampilkan pesan sukses dari Controller (Session Flash) -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- PERBAIKAN 2: Mengubah href="#" menjadi route yang benar -->
    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop Data Produk --}}
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <!-- Menampilkan harga dengan format Rupiah -->
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <!-- Menampilkan nama kategori dari relasi Eloquent -->
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <!-- PERBAIKAN 3: Menambahkan konfirmasi hapus -->
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Data produk tidak tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection