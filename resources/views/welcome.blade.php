@extends('layouts.app')

@section('body-class', 'with-background')

@section('content')
<div class="vh-100 d-flex justify-content-center align-items-center">
  <div class="text-center p-5 rounded shadow" style="max-width: 450px; background: #ffffff;">
    <h1 class="mb-4">Selamat Datang, Admin!</h1>
    <p class="mb-4 text-secondary">
      Sebelum melanjutkan, silakan <a href="{{ route('login') }}" class="fw-bold text-decoration-none">login</a> terlebih dahulu.
    </p>
    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login Sekarang</a>
  </div>
</div>
@endsection
