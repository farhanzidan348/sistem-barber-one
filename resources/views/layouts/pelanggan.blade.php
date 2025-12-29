<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber One | Pelanggan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
    --dark: #0f172a;
    --gold: #facc15;
    --gold-soft: #fde68a;
}

/* ================= GLOBAL ================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    width: 100%;
    min-height: 100%;
    overflow-x: hidden;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #f8fafc;
}

/* ================= NAVBAR ================= */
.navbar-premium {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    padding: 18px 48px;
    z-index: 9999;
    background: transparent;
    transition: all .3s ease;
}

.navbar-premium.scrolled {
    background: rgba(15, 23, 42, 0.95);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 30px rgba(0,0,0,.35);
}

.navbar-brand {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
}

.nav-link {
    color: #e5e7eb;
    font-weight: 600;
    margin-left: 18px;
    padding: 8px 14px;
    border-radius: 12px;
}

.nav-link:hover,
.nav-link.active {
    background: var(--gold);
    color: #000;
}

.btn-logout {
    background: var(--gold);
    color: #000;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 14px;
}

/* ================= LAYOUT FIX ================= */

/* JANGAN PAKAI FLEX DI BODY */
body {
    display: block;
}

/* MAIN SELALU DORONG FOOTER */
main {
    min-height: calc(100vh - 110px);
    padding-top: 110px;
}

/* DASHBOARD */
body.dashboard-page main {
    padding-top: 0;
}

/* ================= HERO ================= */
body.dashboard-page .hero {
    min-height: 100vh;
    padding-top: 90px;
    background:
        linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
        url('/assets/img/barber-hero.jpg') center / cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
}

body.dashboard-page .hero::after {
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
    background: var(--gold);
    font-weight: 700;
    font-size: 18px;
    border: none;
}

/* ================= CONTENT ================= */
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
}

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
}


/* ================= FOOTER FIX FINAL ================= */
footer {
    background: #0f172a;
    color: #e5e7eb;
    padding: 60px 40px;
    margin-top: 80px;
    position: relative;
    z-index: 10;
}

footer .row {
    max-width: 1200px;
    margin: auto;
    row-gap: 30px;
}

footer h6 {
    color: #facc15;
    font-weight: 700;
    margin-bottom: 12px;
    font-size: 15px;
    letter-spacing: 0.5px;
}

footer p {
    margin: 0;
    color: #e5e7eb;
    font-size: 14px;
    line-height: 1.6;
}

/* Map */
footer iframe {
    width: 100%;
    height: 160px;
    border-radius: 12px;
    border: none;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    footer {
        padding: 50px 20px;
        text-align: center;
    }

    footer .row > div {
        margin-bottom: 25px;
    }
}


/* ================= ANIMATION ================= */
.fade-up {
    opacity: 0;
    transform: translateY(40px);
    transition: .8s ease;
}

.fade-up.show {
    opacity: 1;
    transform: translateY(0);
}

/* ================= MOBILE ================= */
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

@yield('style')
</head>

<body class="@yield('body-class')">

<nav class="navbar navbar-expand-lg navbar-premium">
    <a class="navbar-brand" href="{{ route('pelanggan.dashboard') }}">BARBER ONE</a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navPelanggan">
        <i class="bi bi-list"></i>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navPelanggan">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.dashboard') }}">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.layanan.index') }}">Layanan</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.reservasi.create') }}">Reservasi</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.loyalty-program.index') }}">Program Loyalty</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('pelanggan.profil.show') }}">Akun</a></li>
            <li class="nav-item ms-3">
                <form action="{{ route('logout') }}" method="POST">@csrf
                    <button class="btn-logout">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <div class="row">
        <div class="col-md-4">
            <h6>OPENING HOURS</h6>
            <p>09:00 – 21:00</p>
        </div>
        <div class="col-md-4">
            <h6>ALAMAT</h6>
            <p>Pogung Kidul, Mlati — Sleman</p>
        </div>
        <div class="col-md-4">
            <h6>MAP</h6>
            <iframe class="w-100 rounded border-0" height="150"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.0652840287243!2d110.3657!3d-7.7596">
            </iframe>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.querySelector(".navbar-premium");
    const isDashboard = document.body.classList.contains("dashboard-page");

    function updateNavbar() {
        // JIKA BUKAN DASHBOARD → LANGSUNG SOLID
        if (!isDashboard) {
            navbar.classList.add("scrolled");
            return;
        }

        // KHUSUS DASHBOARD
        if (window.scrollY > 80) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }

    updateNavbar();
    window.addEventListener("scroll", updateNavbar);

    // animasi
    document.querySelectorAll('.fade-up').forEach(el => {
        new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('show');
            });
        }).observe(el);
    });
});
</script>

@yield('script')

</body>
</html>
