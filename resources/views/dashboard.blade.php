@extends('layouts.pelanggan')

@section('style')
<style>
:root {
    --gold: #FFD56B;
    --gold-soft: #FFE08A;
    --gold-dark: #E4B200;

    --dark-bg: #1A1A1A;
    --dark-grey: #5A5A5A;
}

/* NAVBAR */
.navbar-custom {
    background: var(--gold);
    padding: 16px 40px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.12);
}

.navbar-custom .nav-link {
    font-weight: 600;
    color: #000;
    margin-left: 20px;
}

.navbar-custom .nav-link:hover {
    color: var(--gold-dark);
}

.navbar-user-icon {
    font-size: 20px;
    margin-right: 6px;
}

/* HERO */
.hero-box {
    background: linear-gradient(135deg, #6A6A6A, #505050);
    color: white;
    padding: 55px;
    border-radius: 22px;
    margin-bottom: 35px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.hero-title {
    font-size: 44px;
    font-weight: 800;
}

.btn-gold {
    background: var(--gold);
    padding: 10px 26px;
    border-radius: 10px;
    font-weight: 700;
    transition: .3s;
}

.btn-gold:hover {
    background: var(--gold-dark);
    transform: translateY(-3px);
}

/* QUICK MENU */
.quick-card {
    background: #fff;
    padding: 26px;
    border-radius: 18px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    transition: .25s ease;
    cursor: pointer;
}

.quick-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 26px rgba(0,0,0,0.15);
}

.quick-icon {
    font-size: 32px;
    color: var(--gold-dark);
    margin-bottom: 8px;
}
</style>
@endsection


{{-- NAVBAR --}}
@section('navbar')
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="#">BARBER ONE</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPelanggan">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPelanggan">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.dashboard') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.layanan') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.reservasi') }}">Reservasi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.loyalty') }}">Program Loyalty</a></li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pelanggan.akun') }}">
                        <i class="bi bi-person-circle navbar-user-icon"></i> Akun
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-dark ms-3" href="{{ route('logout') }}">Logout</a>
                </li>
            </ul>
        </div>

    </div>
</nav>
@endsection


{{-- CONTENT --}}
@section('content')

<div class="hero-box">
    <h1 class="hero-title">BARBER ONE</h1>
    <p class="hero-sub">pulang pulang ganteng</p>

    <a href="{{ route('pelanggan.reservasi.buat') }}" class="btn btn-gold">
        Buat Reservasi
    </a>
</div>

<h4 class="fw-bold mb-3">Akses Cepat</h4>

<div class="row g-4">

    <div class="col-md-4">
        <a href="{{ route('pelanggan.riwayat') }}" class="text-decoration-none text-dark">
            <div class="quick-card">
                <div class="quick-icon"><i class="bi bi-clock-history"></i></div>
                <h6 class="fw-bold">Riwayat Reservasi</h6>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('pelanggan.poin') }}" class="text-decoration-none text-dark">
            <div class="quick-card">
                <div class="quick-icon"><i class="bi bi-star-fill"></i></div>
                <h6 class="fw-bold">Cek Poin Loyalty</h6>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('pelanggan.penukaran') }}" class="text-decoration-none text-dark">
            <div class="quick-card">
                <div class="quick-icon"><i class="bi bi-gift-fill"></i></div>
                <h6 class="fw-bold">Riwayat Penukaran</h6>
            </div>
        </a>
    </div>

</div>

@endsection
