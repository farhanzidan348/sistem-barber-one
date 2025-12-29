@extends('layouts.auth')

@section('content')

<style>
/* =========================================================
REGISTER — MODERN BARBER ONE UI
========================================================= */

body {
    background: #FFFFFF;
}

/* CARD */
.auth-card {
    max-width: 460px;
    margin: 80px auto;
    padding: 38px 36px;
    background: #FFFFFF;
    border-radius: 22px;
    box-shadow: 0 14px 40px rgba(0, 0, 0, .10);
    animation: fadeIn .4s ease;
}

/* TITLE */
.auth-card h3 {
    font-weight: 800;
    color: #000814;
    letter-spacing: .5px;
}

/* LABEL */
.auth-card .form-label {
    font-weight: 600;
    font-size: 14px;
    color: #000814;
}

/* INPUT */
.auth-card .form-control {
    border-radius: 14px;
    padding: 12px 14px;
    border: 1px solid #e5e7eb;
    font-size: 14px;
    transition: .2s ease;
}

.auth-card .form-control:focus {
    border-color: #FFC300;
    box-shadow: 0 0 0 .2rem rgba(255, 195, 0, .35);
}

/* BUTTON */
.auth-card .btn {
    background: #003566;
    color: #ffffff;
    font-weight: 700;
    border-radius: 14px;
    padding: 12px;
    transition: .25s ease;
}

.auth-card .btn:hover {
    background: #FFD60A;
    color: #000814;
    transform: translateY(-1px);
}

/* LINK */
.auth-card a {
    color: #003566;
    font-weight: 600;
    text-decoration: none;
}

.auth-card a:hover {
    color: #FFD60A;
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: none;
    }
}
</style>

<div class="auth-card">
    <h3 class="text-center mb-4 fw-bold">Daftar Akun Barber One</h3>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_pelanggan" class="form-control"
                   required placeholder="Masukkan nama anda">
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_telp" class="form-control"
                   required placeholder="08xxxxxxxxxx">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   required placeholder="email@example.com">
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn w-100 fw-bold py-2">Daftar</button>
    </form>

    <p class="text-center mt-3">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </p>
</div>

@endsection
