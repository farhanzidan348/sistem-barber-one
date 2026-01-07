@extends('layouts.pelanggan')

@section('content')
<div class="container py-5">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Akun Saya</h4>
            <p class="text-muted mb-0">
                Kelola informasi akun dan keamanan akun Anda
            </p>
        </div>
    </div>

    <div class="row g-4">

        {{-- ================= PROFIL CARD ================= --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-4 text-uppercase text-muted small">
                        Informasi Akun
                    </h6>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nama Lengkap</div>
                        <div class="col-sm-8 fw-semibold">{{ $user->nama_pelanggan }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Email</div>
                        <div class="col-sm-8 fw-semibold">{{ $user->email }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">No. Telepon</div>
                        <div class="col-sm-8 fw-semibold">{{ $user->no_telp }}</div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4 text-muted">Alamat</div>
                        <div class="col-sm-8 fw-semibold">
                            {{ $user->alamat ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================= ACTION CARD ================= --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3 text-uppercase text-muted small">
                        Pengaturan Akun
                    </h6>

                    <a href="{{ route('pelanggan.profil.edit') }}"
                       class="btn btn-warning w-100 rounded-pill fw-semibold mb-3">
                        Edit Profil
                    </a>

                    <a href="{{ route('pelanggan.profil.password') }}"
                       class="btn btn-outline-dark w-100 rounded-pill fw-semibold">
                         Ubah Password
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
