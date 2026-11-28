@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

@php
    // Mengambil tanggal jatuh tempo.
    $dueDate = \Carbon\Carbon::parse($borrowing->due_date)->startOfDay();

    // Jika sudah dikembalikan, gunakan tanggal kembali.
    // Jika belum, gunakan tanggal hari ini.
    $checkDate = $borrowing->return_date
        ? \Carbon\Carbon::parse($borrowing->return_date)->startOfDay()
        : now()->startOfDay();

    // Menghitung jumlah hari keterlambatan.
    $lateDays = $checkDate->greaterThan($dueDate)
        ? (int) $dueDate->diffInDays($checkDate)
        : 0;
@endphp

<div class="detail-header">
    <h1>Detail Peminjaman</h1>
    <p>Informasi lengkap transaksi peminjaman buku.</p>
</div>

{{-- Informasi Peminjaman --}}
<div class="detail-card">

    <div class="detail-card-header">
        <h3>Informasi Peminjaman</h3>
    </div>

    <div class="detail-card-body">

        <div class="detail-row">
            <div class="detail-label">Anggota</div>
            <div class="detail-value">
                {{ $borrowing->member->name ?? '-' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Petugas</div>
            <div class="detail-value">
                {{ $borrowing->user->name ?? '-' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Tanggal Pinjam</div>
            <div class="detail-value">
                {{ $borrowing->borrow_date }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Tanggal Jatuh Tempo</div>
            <div class="detail-value">
                {{ $borrowing->due_date }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Tanggal Kembali</div>
            <div class="detail-value">
                {{ $borrowing->return_date ?? 'Belum dikembalikan' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Status</div>
            <div class="detail-value">
                {{ ucfirst($borrowing->status) }}
            </div>
        </div>

        {{-- Keterangan Keterlambatan --}}
        <div class="detail-row">
            <div class="detail-label">Keterangan</div>
            <div class="detail-value">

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
                            Belum dikembalikan (Terlambat {{ $lateDays }} hari)
                        </span>
                    @else
                        <span style="color: orange; font-weight: bold;">
                            Belum dikembalikan
                        </span>
                    @endif
                @endif

            </div>
        </div>

    </div>
</div>

<br>

{{-- Daftar Buku --}}
<div class="detail-card">

    <div class="detail-card-header">
        <h3>Daftar Buku yang Dipinjam</h3>
    </div>

    <div class="detail-card-body">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Jumlah Dipinjam</th>
                    <th>Stok Saat Ini</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($borrowing->details as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $detail->book->title ?? 'Buku tidak ditemukan' }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>{{ $detail->book->stock ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Tidak ada buku dalam peminjaman ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<div class="detail-actions">
    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

@endsection