
@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="detail-header">
    <h1>Edit Buku</h1>
    <p>Ubah informasi data buku.</p>
</div>

<div class="detail-card">

    <div class="detail-card-header">
        <h3>Form Edit Buku</h3>
    </div>

    <div class="detail-card-body">

        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="title"
                    class="form-control"
                    value="{{ old('title', $book->title) }}" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="author"
                    class="form-control"
                    value="{{ old('author', $book->author) }}" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="year"
                    class="form-control"
                    value="{{ old('year', $book->year) }}" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock"
                    class="form-control"
                    value="{{ old('stock', $book->stock) }}" min="0" required>
            </div>

            <div class="detail-actions">
                <a href="{{ route('books.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
