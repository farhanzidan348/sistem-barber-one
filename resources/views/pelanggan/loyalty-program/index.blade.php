@extends('layouts.pelanggan')

@section('content')

<div class="container py-5">

    {{-- ================= ALERT ================= --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ================= TOTAL POIN ================= --}}
    <div class="card border-0 shadow-sm mb-5"
         style="border-radius: 22px; background: linear-gradient(135deg,#0f172a,#1e293b);">

        <div class="card-body text-center py-5 text-white">
            <h6 class="text-uppercase opacity-75 mb-2">Total Poin Anda</h6>

            <h1 class="fw-bold display-4 mb-2 text-warning">
                {{ $pelanggan->total_poin }}
            </h1>

            <p class="mb-0 opacity-75">
                Gunakan poin untuk menukarkan reward menarik 
            </p>
        </div>
    </div>

    {{-- ================= HEADER DAFTAR REWARD + RIWAYAT ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Daftar Reward</h4>

     
        <a href="{{ route('pelanggan.loyalty-program.riwayat') }}"
           class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
            Riwayat Penukaran
        </a>
    </div>

    {{-- ================= DAFTAR REWARD ================= --}}
    <div class="row g-4">

        @foreach ($program as $p)
            <div class="col-lg-4 col-md-6">

                <div class="card h-100 border-0 shadow-sm reward-card"
                     style="border-radius: 22px; transition: .3s;">

                    <div class="card-body d-flex flex-column p-4">

                        <h5 class="fw-bold mb-2">
                            {{ $p->nama_program }}
                        </h5>

                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">
                            {{ $p->syarat_poin }} Poin
                        </span>

                        @if($p->deskripsi)
                            <p class="text-muted small mt-2">
                                {{ $p->deskripsi }}
                            </p>
                        @endif

                        <div class="mt-auto pt-3">

                            @if($pelanggan->total_poin >= $p->syarat_poin)
                                <button 
                                    class="btn btn-warning w-100 fw-bold rounded-pill py-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmModal{{ $p->id_program }}">
                                    Tukar Poin
                                </button>
                            @else
                                <button class="btn btn-secondary w-100 rounded-pill py-2" disabled>
                                    Poin Tidak Cukup
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= MODAL KONFIRMASI ================= --}}
            <div class="modal fade" id="confirmModal{{ $p->id_program }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4">

                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Penukaran</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p>
                                Tukarkan <b>{{ $p->syarat_poin }} poin</b> untuk reward:
                            </p>
                            <h6 class="fw-bold text-warning">{{ $p->nama_program }}</h6>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <form action="{{ route('pelanggan.loyalty-program.claim', $p->id_program) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning fw-bold">
                                    Ya, Tukar
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>

{{-- ================= STYLE ================= --}}
<style>
.reward-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 45px rgba(0,0,0,.12);
}
</style>

@endsection
