
@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Daftar Anggota</h1>
    </div>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <div class="detail-actions">
        <a href="{{ route('members.create') }}" class="btn btn-primary">
            + Tambah Anggota
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->address }}</td>
                    <td>
                        <a href="{{ route('members.show', $member->id) }}"
                           class="btn btn-primary">
                            Detail
                        </a>

                        <a href="{{ route('members.edit', $member->id) }}"
                           class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('members.destroy', $member->id) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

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
                    <td colspan="5" style="text-align:center;">
                        Belum ada data anggota.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
