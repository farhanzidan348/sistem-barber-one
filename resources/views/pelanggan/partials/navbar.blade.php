<nav class="navbar navbar-expand-lg" style="background: var(--gold); padding:14px 30px;">
    <a class="navbar-brand fw-bold" href="{{ route('pelanggan.dashboard') }}">BARBER ONE</a>

    <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav align-items-center gap-3">
           <li><a class="nav-link {{ request()->is('pelanggan/dashboard') ? 'active' : '' }}"
       href="{{ route('pelanggan.dashboard') }}">Home</a></li>

<li><a class="nav-link {{ request()->is('pelanggan/layanan*') ? 'active' : '' }}"
       href="{{ route('pelanggan.layanan.index') }}">Layanan</a></li>

<li><a class="nav-link {{ request()->is('pelanggan/reservasi*') ? 'active' : '' }}"
       href="{{ route('pelanggan.reservasi.create') }}">Reservasi</a></li>

<li>
    <a class="nav-link {{ request()->is('pelanggan/loyalty-program*') ? 'active' : '' }}"
       href="{{ route('pelanggan.loyalty-program.index') }}">
        Loyalty Program
    </a>
</li>

<li><a class="nav-link {{ request()->is('pelanggan/profil*') ? 'active' : '' }}"
       href="{{ route('pelanggan.profil.show') }}">
       <i class="bi bi-person-circle"></i>
   </a>
</li>
        </ul>
    </div>
</nav>
