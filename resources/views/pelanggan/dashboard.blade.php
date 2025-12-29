@extends('layouts.pelanggan')

@section('body-class', 'dashboard-page')

@section('style')
<style>
/* ===============================
   HERO SECTION
================================ */
.hero {
    position: relative;
    width: 100%;
    min-height: calc(100vh - 90px);
    padding-top: 90px;
    background:
        linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
        url('/assets/img/barber-hero.jpg') center / cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* overlay */
.hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(0,0,0,.65),
        rgba(0,0,0,.4),
        rgba(0,0,0,.7)
    );
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
    padding: 40px;
    color: #fff;
    animation: fadeUp 1s ease forwards;
}

.hero h1 {
    font-size: 64px;
    font-weight: 900;
}

.hero p {
    font-size: 20px;
    margin: 16px 0 32px;
}

.btn-hero {
    padding: 16px 48px;
    border-radius: 40px;
    background: #facc15;
    color: #000;
    font-weight: 700;
    font-size: 18px;
    border: none;
}

/* ===============================
   QUICK ACCESS
================================ */
.quick-wrapper {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 26px;
    margin: 100px auto;
}

.quick-item {
    background: #fff;
    padding: 36px 28px;
    border-radius: 26px;
    text-align: center;
    box-shadow: 0 14px 35px rgba(0,0,0,.08);
    transition: .3s;
}

.quick-item:hover {
    transform: translateY(-8px);
}

.quick-item i {
    font-size: 46px;
    color: #facc15;
    margin-bottom: 12px;
}

/* ===============================
   SERVICES
================================ */
.section-title {
    font-size: 34px;
    font-weight: 900;
    margin-bottom: 36px;
}

.service-wrapper {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 28px;
}

.service-card {
    background: #fff;
    padding: 32px;
    border-radius: 26px;
    text-align: center;
    box-shadow: 0 12px 30px rgba(0,0,0,.08);
}

/* ===============================
   ABOUT
================================ */
.about {
    margin: 120px 0;
    padding: 70px;
    background: #fff;
    border-radius: 36px;
}

/* ===============================
   ANIMATION
================================ */
.fade-up {
    opacity: 0;
    transform: translateY(40px);
    transition: .8s ease;
}

.fade-up.show {
    opacity: 1;
    transform: translateY(0);
}

/* ===============================
   MOBILE
================================ */
@media (max-width: 768px) {
    .hero h1 {
        font-size: 38px;
    }

    .hero p {
        font-size: 16px;
    }

    .about {
        padding: 32px;
    }
}
</style>
@endsection


@section('content')

<section class="hero">
    <div class="hero-content fade-up">
        <h1>BARBER ONE</h1>
        <p>Pulang ganteng, tampil percaya diri</p>

        <a href="{{ route('pelanggan.reservasi.create') }}" class="btn-hero">
            Reservasi Sekarang
        </a>
    </div>
</section>

<section class="quick-wrapper container fade-up">
    <a href="{{ route('pelanggan.reservasi.riwayat') }}" class="text-decoration-none text-dark">
        <div class="quick-item">
            <i class="bi bi-clock-history"></i>
            <h5>Riwayat Reservasi</h5>
            <p>Cek histori layanan kamu</p>
        </div>
    </a>

    <a href="{{ route('pelanggan.poin.index') }}" class="text-decoration-none text-dark">
        <div class="quick-item">
            <i class="bi bi-stars"></i>
            @php $poin = auth()->guard('pelanggan')->user()->total_poin; @endphp
            <h5>Poin Loyalty</h5>
            <p>Total: <b>{{ $poin }}</b></p>
        </div>
    </a>
</section>

<section class="container fade-up">
    <h3 class="section-title">Layanan Kami</h3>

    <div class="service-wrapper">
        <div class="service-card">
            <i class="bi bi-scissors"></i>
            <h5>Haircut</h5>
            <p>Potongan rapi & profesional</p>
        </div>

        <div class="service-card">
            <i class="bi bi-palette"></i>
            <h5>Hair Coloring</h5>
            <p>Warna modern & premium</p>
        </div>

        <div class="service-card">
            <i class="bi bi-lightning-charge"></i>
            <h5>Perming</h5>
            <p>Gaya rambut lebih hidup</p>
        </div>
    </div>
</section>

<section class="about fade-up container">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h3>About Barber One</h3>
            <p>Barber One menghadirkan Preventasi terbaik dengan barber profesional.</p>
        </div>
        <div class="col-md-6 text-center">
            <img src="/assets/img/barber-about.jpg" class="img-fluid" alt="Barber One">
        </div>
    </div>
</section>

@endsection


@section('script')
<script>
document.querySelectorAll('.fade-up').forEach(el => {
    new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('show');
        });
    }).observe(el);
});
</script>
@endsection
