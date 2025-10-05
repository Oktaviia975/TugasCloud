@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Detail Peminjaman</h2>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Judul Buku: {{ $loan->book->title }}</h5>
            <p class="card-text">Nama Peminjam: {{ $loan->borrower_name }}</p>
            <p class="card-text">Tanggal Pinjam: {{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d-m-Y') }}</p>
            <p class="card-text">Tanggal Kembali: {{ \Carbon\Carbon::parse($loan->returned_at)->format('d-m-Y') }}</p>
            
        </div>
    </div>

    <a href="{{ route('loans.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
