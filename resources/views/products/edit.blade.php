
@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Produk</h3>

    <form action="{{ route('products.update', $product->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name"
                class="form-control"
                value="{{ old('name', $product->name) }}">

            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price"
                class="form-control"
                value="{{ old('price', $product->price) }}">

            @error('price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Kategori Produk</label>
            <select name="category_id" class="form-select">
                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('products.index') }}"
            class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
