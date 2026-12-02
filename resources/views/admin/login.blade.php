@extends('layouts.app')

@section('title', 'Masuk Konsol Dewan Kurator | Toba Kuliner')

@section('content')
<div class="container py-5" style="max-width: 480px;">
    <div class="surface-flat p-4 p-md-5">
        <h1 class="h4 mb-1">Konsol Dewan Kurator &amp; Administrator</h1>
        <p class="text-muted-toba small mb-4">
            Khusus Dewan Kurator untuk mengelola Cerita Induk Hidangan Pusaka, menyetujui usulan pengguna, dan mengesahkan Label Otentik Batak.
        </p>

        @if($errors->any())
            <div class="alert alert-danger small py-2" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="adminLoginEmail" class="form-label">Email Kurator / Admin</label>
                <input type="email" id="adminLoginEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
            </div>
            <div class="mb-4">
                <label for="adminLoginPassword" class="form-label">Kata Sandi</label>
                <input type="password" id="adminLoginPassword" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>
            <button type="submit" class="btn btn-maroon w-100">Masuk Konsol Kurator</button>
        </form>
    </div>
</div>
@endsection
