
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')

<div class="container">

    <div class="detail-header">
        <h1>Detail Anggota</h1>
    </div>

    <div class="detail-card">

        <div class="detail-card-header">
            Informasi Anggota
        </div>

        <div class="detail-card-body">

            <div class="detail-row">
                <div class="detail-label">Nama</div>
                <div class="detail-value">
                    {{ $member->name }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nomor Telepon</div>
                <div class="detail-value">
                    {{ $member->phone }}
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Alamat</div>
                <div class="detail-value">
                    {{ $member->address }}
                </div>
            </div>

        </div>
    </div>

    <div class="detail-actions">

        <a href="{{ route('members.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning">
            Edit Anggota
        </a>

    </div>

</div>

@endsection
