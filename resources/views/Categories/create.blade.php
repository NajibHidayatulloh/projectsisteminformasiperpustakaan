
@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Tambah Kategori</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Form Tambah Kategori
        </div>

        <div class="detail-card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Kategori</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        class="form-control"
                        placeholder="Masukkan nama kategori"
                    >
                </div>

                <div class="detail-actions">

                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        Kembali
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
