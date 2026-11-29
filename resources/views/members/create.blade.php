@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

@php
    // Jika validasi gagal, baris buku yang sudah diisi dikembalikan lagi.
    $oldBooks = old('books', [['book_id' => '', 'quantity' => 1]]);
@endphp

<div class="container">

    <div class="detail-header">
        <h1>Tambah Peminjaman</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Form Tambah Peminjaman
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

            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Anggota</label>
                    <select name="member_id" class="form-control">
                        <option value="">-- Pilih Anggota --</option>

                        @foreach ($members as $member)
                            <option value="{{ $member->id }}"
                                @selected(old('member_id') == $member->id)>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('member_id')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Buku dan Jumlah</label>

                    <div id="book-rows">
                        @foreach ($oldBooks as $i => $row)
                            <div class="book-row"
                                 style="display:flex; gap:10px; align-items:center; margin-bottom:8px;">
                                <select name="books[{{ $i }}][book_id]"
                                        class="form-control" style="flex:3;">
                                    <option value="">-- Pilih Buku --</option>

                                    @foreach ($books as $book)
                                        <option value="{{ $book->id }}"
                                            @selected(($row['book_id'] ?? '') == $book->id)>
                                            {{ $book->title }} (Stok: {{ $book->stock }})
                                        </option>
                                    @endforeach
                                </select>

                                <input type="number" name="books[{{ $i }}][quantity]"
                                       min="1" value="{{ $row['quantity'] ?? 1 }}"
                                       class="form-control" style="flex:1;"
                                       placeholder="Jumlah">

                                <button type="button" class="btn btn-secondary btn-remove-row">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-book-row" class="btn btn-secondary" style="margin-bottom:15px;">
                        + Tambah Buku
                    </button>
                </div>

                <p style="font-size:13px; color:#64748b; margin-bottom:5px;">
                    Tanggal pinjam dicatat otomatis hari ini, dan jatuh tempo 7 hari setelahnya.
                </p>

                <div class="detail-actions">
                    <a href="{{ route('borrowings.index') }}"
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

{{-- Template satu baris buku, dipakai tombol "+ Tambah Buku". --}}
<template id="book-row-template">
    <div class="book-row"
         style="display:flex; gap:10px; align-items:center; margin-bottom:8px;">
        <select name="books[__INDEX__][book_id]" class="form-control" style="flex:3;">
            <option value="">-- Pilih Buku --</option>

            @foreach ($books as $book)
                <option value="{{ $book->id }}">
                    {{ $book->title }} (Stok: {{ $book->stock }})
                </option>
            @endforeach
        </select>

        <input type="number" name="books[__INDEX__][quantity]"
               min="1" value="1" class="form-control" style="flex:1;"
               placeholder="Jumlah">

        <button type="button" class="btn btn-secondary btn-remove-row">
            Hapus
        </button>
    </div>
</template>

<script>
    (function () {
        const rows = document.getElementById('book-rows');
        const template = document.getElementById('book-row-template');
        const addButton = document.getElementById('add-book-row');

        // Index berikutnya dimulai setelah baris yang sudah ada.
        let nextIndex = rows.querySelectorAll('.book-row').length;

        addButton.addEventListener('click', function () {
            const html = template.innerHTML.replace(/__INDEX__/g, nextIndex++);
            rows.insertAdjacentHTML('beforeend', html);
        });

        rows.addEventListener('click', function (event) {
            if (!event.target.classList.contains('btn-remove-row')) {
                return;
            }

            const row = event.target.closest('.book-row');

            // Minimal harus ada satu baris buku.
            if (rows.querySelectorAll('.book-row').length > 1) {
                row.remove();
            } else {
                row.querySelector('select').value = '';
                row.querySelector('input').value = 1;
            }
        });
    })();
</script>

@endsection