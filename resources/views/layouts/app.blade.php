<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber One | Admin Panel</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           DESIGN SYSTEM — BARBER ONE (FINAL & FIXED)
        ============================================================ */

        :root {
            /* MAIN PALETTE */
            --dark: #000814;
            --dark-soft: #001D3D;
            --blue: #003566;
            --gold: #FFC300;
            --gold-soft: #FFD60A;
            --white: #FFFFFF;

            /* TEXT */
            --text-dark: #000814;
            --muted: #6c757d;

            /* SHADOW & RADIUS */
            --radius: 20px;
            --radius-sm: 12px;
            --shadow-sm: 0 6px 16px rgba(0,0,0,.08);
            --shadow-md: 0 10px 28px rgba(0,0,0,.10);
            --shadow-lg: 0 16px 40px rgba(0,0,0,.14);
        }

        * {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--white);
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            letter-spacing: .25px;
        }

        /* ============================================================
           NAVBAR
        ============================================================ */
        .navbar {
            background: var(--gold);
            padding: 14px 48px;
            box-shadow: var(--shadow-md);
            z-index: 1030;
        }

        .navbar-brand {
            color: var(--dark);
            font-weight: 900;
            font-size: 1.4rem;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            color: var(--dark);
            font-weight: 600;
            padding: 8px 12px;
            position: relative;
            transition: all .25s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #000;
            opacity: .85;
        }

        .navbar-nav .nav-link.active {
            color: #000 !important;
            font-weight: 700;
        }

        .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 100%;
            height: 3px;
            background: var(--dark);
            border-radius: 6px;
        }

        /* ============================================================
           LOGOUT BUTTON
        ============================================================ */
        .btn-logout {
            background: var(--dark);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 9px 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all .25s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-logout:hover {
            background: var(--dark-soft);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* ============================================================
           MAIN CONTENT
        ============================================================ */
        main {
            padding: 48px 68px;
            min-height: calc(100vh - 300px);
        }

        /* ============================================================
           CARD SYSTEM
        ============================================================ */
        .card,
        .card-modern,
        .filter-card {
            background: var(--dark-soft);
            border-radius: var(--radius);
            border: none;
            box-shadow: var(--shadow-md);
            color: #fff;
        }

        .filter-card {
            background: linear-gradient(180deg, #001D3D, #00172f);
        }

        /* ============================================================
           TABLE
        ============================================================ */
        table {
            font-size: .95rem;
        }

        table thead {
            background: var(--gold) !important;
            color: var(--dark) !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        table tbody tr {
            transition: background .2s ease;
        }

        table tbody tr:hover {
            background: rgba(255, 214, 10, 0.15) !important;
        }

        /* ============================================================
           BUTTON & BADGE
        ============================================================ */
        .btn {
            border-radius: var(--radius-sm);
            font-weight: 600;
        }

        .badge {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 999px;
            letter-spacing: .3px;
        }

        /* ============================================================
           TEXT
        ============================================================ */
        .text-muted {
            color: var(--muted) !important;
        }

        /* ============================================================
           FOOTER
        ============================================================ */
        footer {
            background-color: var(--dark);
            color: #fff;
            padding: 56px 68px;
        }

        footer h6 {
            color: var(--gold);
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: .5px;
        }

        footer p,
        footer li {
            color: #e0e0e0;
            font-size: .95rem;
        }

        footer iframe {
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-lg);
        }

        footer hr {
            opacity: .25;
        }
    </style>
</head>

<body>


{{-- ================= NAVBAR ================= --}}
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            BARBER ONE
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav align-items-center gap-3">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/reservasi*') ? 'active' : '' }}"
                       href="{{ route('admin.reservasi.index') }}">
                        Reservasi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/layanan*') ? 'active' : '' }}"
                       href="{{ route('admin.layanan.index') }}">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/loyalty*') ? 'active' : '' }}"
                       href="{{ route('admin.loyalty.index') }}">
                        Program Loyalty
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/pelanggan*') ? 'active' : '' }}"
                       href="{{ route('admin.pelanggan.index') }}">
                        Pelanggan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/laporan/loyalty*') ? 'active' : '' }}"
                       href="{{ route('admin.laporan.loyalty') }}">
                        Poin Loyalty
                    </a>
                </li>

                <li class="nav-item ms-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>
        </div>
    </div>
</nav>

{{-- ================= MAIN ================= --}}
<main>
    @yield('content')
</main>

{{-- ================= FOOTER ================= --}}
<footer class="mt-5">
    <div class="container-fluid">
        <div class="row g-4">

            <div class="col-md-4">
                <h6>OPENING HOURS</h6>
                <ul class="list-unstyled mb-0">
                    <li>Senin – Minggu</li>
                    <li><strong>09.00 – 21.00</strong></li>
                </ul>
            </div>

            <div class="col-md-5">
                <h6>ALAMAT KAMI</h6>
                <p>Jl. Pogung Kidul No.2a, Sleman, Yogyakarta</p>
                <p><i class="bi bi-telephone"></i> 0882-0079-48916</p>
            </div>

            <div class="col-md-3">
                <h6>LOKASI</h6>
                <iframe
                    class="w-100 border-0"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3954.3267075099364!2d110.36574147460962!3d-7.824959992190248"
                    height="150"
                    loading="lazy">
                </iframe>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="d-flex justify-content-between flex-wrap small mt-3">
            <div>Barber One — pulang pulang ganteng</div>
            <div>
                Developed by
                <span class="text-warning fw-semibold">
                    
                </span>
            </div>
        </div>
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Hapus backdrop modal jika masih ada
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

    // Reset body state
    document.body.classList.remove('modal-open');
    document.body.style.overflow = 'auto';
});
</script>
</body>
</html>
