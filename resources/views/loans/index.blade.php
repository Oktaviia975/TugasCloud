@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Daftar Peminjaman</h2>

    {{-- Form pencarian nama peminjam --}}
    <form method="GET" action="{{ route('loans.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari nama peminjam..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>

    <a href="{{ route('loans.create') }}" class="btn btn-success mb-3">Tambah Peminjaman</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->borrower_name }}</td>
                <td>{{ $loan->borrowed_at }}</td>
                <td>{{ $loan->returned_at }}</td>
                <td>
                    <a href="{{ route('loans.show', $loan->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('loans.edit', $loan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('loans.destroy', $loan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data peminjam ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
