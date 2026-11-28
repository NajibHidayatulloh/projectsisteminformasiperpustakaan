
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Tambah Buku</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Form Tambah Buku
        </div>

        <div class="detail-card-body">

            <form action="{{ route('books.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="title">Judul</label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title') }}"
                           class="form-control">

                    @error('title')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="author">Penulis</label>
                    <input type="text" name="author" id="author"
                           value="{{ old('author') }}"
                           class="form-control">

                    @error('author')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori</label>
                    <select name="category_id" id="category_id"
                            class="form-control">

                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="year">Tahun Terbit</label>
                    <input type="number" name="year" id="year"
                           value="{{ old('year') }}"
                           class="form-control">

                    @error('year')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stock">Stok</label>
                    <input type="number" name="stock" id="stock"
                           value="{{ old('stock', 0) }}"
                           class="form-control">

                    @error('stock')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="detail-actions">
                    <a href="{{ route('books.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
