
@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Tambah Anggota</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Form Tambah Anggota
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

            <form action="{{ route('members.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="form-control">

                    @error('name')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           class="form-control">

                    @error('phone')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" rows="3"
                              class="form-control">{{ old('address') }}</textarea>

                    @error('address')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="detail-actions">
                    <a href="{{ route('members.index') }}"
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
