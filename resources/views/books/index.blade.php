
@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Daftar Buku</h1>
    </div>

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px 16px; border-radius:6px; margin-bottom:15px; font-size:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="background:#fee2e2; color:#dc2626; padding:12px 16px; border-radius:6px; margin-bottom:15px; font-size:14px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="detail-actions">
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            + Tambah Buku
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $books->firstItem() + $loop->index }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->year }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>
                        <a href="{{ route('books.show', $book->id) }}"
                           class="btn btn-primary">
                            Detail
                        </a>

                        <a href="{{ route('books.edit', $book->id) }}"
                           class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('books.destroy', $book->id) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada buku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
{{ $books->links('vendor.pagination.custom') }}
</div>

@endsection
