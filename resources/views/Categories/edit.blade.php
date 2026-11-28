
@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="detail-header">
    <h1>Edit Kategori</h1>
    <p>Ubah informasi kategori buku.</p>
</div>

<div class="detail-card">

    <div class="detail-card-header">
        <h3>Form Edit Kategori</h3>
    </div>

    <div class="detail-card-body">

        {{-- Menampilkan pesan error validasi --}}
        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Kategori</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Masukkan nama kategori"
                    required
                >
            </div>

            <div class="detail-actions">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Kategori
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
