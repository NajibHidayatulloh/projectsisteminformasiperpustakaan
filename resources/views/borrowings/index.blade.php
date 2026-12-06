
@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<h1>Data Peminjaman</h1>

<div style="margin-bottom: 20px;">
    <a href="{{ route('borrowings.create') }}"
       class="btn btn-primary">
        + Tambah Peminjaman
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Anggota</th>
            <th>Petugas</th>
            <th>Tanggal Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($borrowings as $borrowing)
            <tr>
                <td>{{ $borrowing->id }}</td>

                <td>{{ $borrowing->member->name ?? '-' }}</td>

                <td>{{ $borrowing->user->name ?? '-' }}</td>

                <td>{{ $borrowing->borrow_date }}</td>

                <td>{{ $borrowing->due_date }}</td>

                <td>
                    @if ($borrowing->status === 'borrowed')
                        <span class="status-borrowed">
                            Dipinjam
                        </span>
                    @else
                        <span class="status-returned">
                            Dikembalikan
                        </span>
                    @endif
                </td>
                <td>
    @php
        $dueDate = \Carbon\Carbon::parse($borrowing->due_date)->startOfDay();

        $checkDate = $borrowing->return_date
            ? \Carbon\Carbon::parse($borrowing->return_date)->startOfDay()
            : now()->startOfDay();

        $lateDays = $checkDate->greaterThan($dueDate)
            ? (int) $dueDate->diffInDays($checkDate)
            : 0;
    @endphp

    @if ($borrowing->return_date)
        @if ($lateDays > 0)
            <span style="color: red; font-weight: bold;">
                Terlambat {{ $lateDays }} hari
            </span>
        @else
            <span style="color: green; font-weight: bold;">
                Tepat Waktu
            </span>
        @endif
    @else
        @if ($lateDays > 0)
            <span style="color: red; font-weight: bold;">
                Terlambat {{ $lateDays }} hari
            </span>
        @else
            <span style="color: orange; font-weight: bold;">
                Belum Dikembalikan
            </span>
        @endif
    @endif
</td>

                <td>
                    <div style="display: flex; gap: 6px; align-items: center;">

                        <a href="{{ route('borrowings.show', $borrowing->id) }}"
                           class="btn btn-primary">
                            Detail
                        </a>

                        @if ($borrowing->status === 'borrowed')
                            <form
                                action="{{ route('borrowings.return', $borrowing->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-warning">
                                    Kembalikan
                                </button>
                            </form>
                        @endif

                    </div>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 25px;">
                    Belum ada data peminjaman.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $borrowings->links('vendor.pagination.custom') }}
@endsection
