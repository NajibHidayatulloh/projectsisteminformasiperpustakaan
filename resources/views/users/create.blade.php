
@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Tambah Pengguna</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Form Tambah Pengguna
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

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           class="form-control" required>

                    @error('name')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control" required>

                    @error('email')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control" required>

                    @error('password')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation"
                           name="password_confirmation"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role"
                            class="form-control" required>

                        <option value="">-- Pilih Role --</option>

                        <option value="admin"
                            {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="petugas"
                            {{ old('role') == 'petugas' ? 'selected' : '' }}>
                            Petugas
                        </option>

                    </select>

                    @error('role')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="detail-actions">
                    <a href="{{ route('users.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pengguna
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
