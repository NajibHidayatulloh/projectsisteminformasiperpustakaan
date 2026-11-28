
@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')

<div class="detail-header">
    <h1>Edit Anggota</h1>
    <p>Ubah informasi data anggota perpustakaan.</p>
</div>

<div class="detail-card">

    <div class="detail-card-header">
        <h3>Form Edit Anggota</h3>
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

        <form action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Anggota</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name', $member->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input
                    type="text"
                    name="phone"
                    id="phone"
                    class="form-control"
                    value="{{ old('phone', $member->phone) }}"
                >
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea
                    name="address"
                    id="address"
                    class="form-control"
                    rows="4"
                >{{ old('address', $member->address) }}</textarea>
            </div>

            <div class="detail-actions">
                <a href="{{ route('members.index') }}" class="btn btn-secondary">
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
