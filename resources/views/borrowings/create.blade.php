
@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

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
                    <label>Buku</label>
                    <select name="book_id" class="form-control">
                        <option value="">-- Pilih Buku --</option>

                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                @selected(old('book_id') == $book->id)>
                                {{ $book->title }} (Stok: {{ $book->stock }})
                            </option>
                        @endforeach
                    </select>

                    @error('book_id')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="quantity" min="1"
                           value="{{ old('quantity', 1) }}"
                           class="form-control">

                    @error('quantity')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="borrow_date"
                           value="{{ old('borrow_date', date('Y-m-d')) }}"
                           class="form-control">

                    @error('borrow_date')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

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

@endsection
