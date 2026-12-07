@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Daftar Anggota</h1>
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
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>{{ $members->firstItem() + $loop->index }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->phone }}</td>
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
                    <td colspan="4" style="text-align:center;">
                        Belum ada data anggota.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $members->links('vendor.pagination.custom') }}
</div>

@endsection