@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Peminjaman</h2>

    <form action="{{ route('loans.update', $loan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="book_id" class="form-label">Judul Buku</label>
            <select name="book_id" class="form-select" required>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}" {{ $loan->book_id == $book->id ? 'selected' : '' }}>
                        {{ $book->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="borrower_name" class="form-label">Nama Peminjam</label>
            <input type="text" name="borrower_name" class="form-control" value="{{ $loan->borrower_name }}" required>
        </div>

        <div class="mb-3">
            <label for="borrowed_at" class="form-label">Tanggal Pinjam</label>
            <input type="date" name="borrowed_at" class="form-control" value="{{ \Carbon\Carbon::parse($loan->borrowed_at)->format('Y-m-d') }}" required>
        </div>

        <!-- Menambahkan Input untuk Tanggal Pengembalian -->
        <div class="mb-3">
            <label for="returned_at" class="form-label">Tanggal Pengembalian</label>
            <input type="date" name="returned_at" class="form-control" value="{{ $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('Y-m-d') : '' }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
