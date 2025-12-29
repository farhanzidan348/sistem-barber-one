@extends('layouts.auth')

@section('content')

<style>
/* =========================================================
LOGIN — MODERN BARBER ONE UI
========================================================= */

body {
    background: #FFFFFF;
}

/* CARD */
.auth-card {
    max-width: 420px;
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
.auth-card label {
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
.btn-auth {
    background: #003566;
    color: #ffffff;
    font-weight: 700;
    border-radius: 14px;
    padding: 12px;
    transition: .25s ease;
}

.btn-auth:hover {
    background: #FFD60A;
    color: #000814;
    transform: translateY(-1px);
}

/* LINK */
.auth-card a {
    color: #003566;
    text-decoration: none;
    font-weight: 600;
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
    <h3 class="text-center fw-bold mb-4">Login Barber One</h3>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-4" required>

        <button class="btn btn-auth w-100 mb-3">Masuk</button>

        <div class="text-center">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-bold">Daftar</a>
        </div>
    </form>
</div>

@endsection
