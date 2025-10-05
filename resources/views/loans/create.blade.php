@extends('layouts.app')

<!-- Tambahkan di dalam @section('head') jika ada, atau di layout utama -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Tambahkan sebelum </body> atau di dalam @section('scripts') -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Jika belum ada -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#book_id').select2({
            placeholder: "Cari judul buku...",
            allowClear: true
        });
    });
</script>



@section('content')
<div class="container mt-5">
    <h2>Tambah Peminjaman</h2>

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="book_id" class="form-label">Judul Buku</label>
            <select name="book_id" id="book_id" class="form-select" required>
    @foreach ($books as $book)
        <option value="{{ $book->id }}">{{ $book->title }}</option>
    @endforeach
</select>

        </div>

        <div class="mb-3">
            <label for="borrower_name" class="form-label">Nama Peminjam</label>
            <input type="text" name="borrower_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="borrowed_at" class="form-label">Tanggal Pinjam</label>
            <input type="date" name="borrowed_at" class="form-control" required>
        </div>

        <!-- Tambahan Tanggal Pengembalian -->
        <div class="mb-3">
            <label for="returned_at" class="form-label">Tanggal Pengembalian</label>
            <input type="date" name="returned_at" class="form-control" required>
        </div>

        <button type="submit" cqlass="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
