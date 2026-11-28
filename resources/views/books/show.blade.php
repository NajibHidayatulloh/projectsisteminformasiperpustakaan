@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Detail Buku</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Informasi Buku
        </div>

        <div class="detail-card-body">

            <div class="detail-row">
                <div class="detail-label">Judul</div>
                <div class="detail-value">{{ $book->title }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Penulis</div>
                <div class="detail-value">{{ $book->author }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Tahun Terbit</div>
                <div class="detail-value">{{ $book->year }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Kategori</div>
                <div class="detail-value">{{ $book->category->name ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Stok</div>
                <div class="detail-value">{{ $book->stock }}</div>
            </div>

        </div>
    </div>

    <div class="detail-actions">
        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
            Edit Buku
        </a>
    </div>

</div>

@endsection