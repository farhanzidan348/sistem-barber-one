@extends('layouts.pelanggan')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                {{-- HEADER --}}
                <div class="text-center p-4"
                     style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #fff;">
                    <h4 class="fw-bold mb-1">Konfirmasi Penukaran</h4>
                    <p class="mb-0 opacity-75">
                        Pastikan detail reward sebelum melanjutkan
                    </p>
                </div>

                {{-- BODY --}}
                <div class="card-body p-4 text-center">

                    {{-- Reward Info --}}
                    <h5 class="fw-bold mb-2">
                        {{ $reward->nama_program }}
                    </h5>

                    @if($reward->deskripsi)
                        <p class="text-muted mb-3">
                            {{ $reward->deskripsi }}
                        </p>
                    @endif

                    <div class="my-4">
                        <span class="badge bg-warning text-dark px-4 py-2 fs-6 rounded-pill">
                            {{ $reward->syarat_poin }} Poin
                        </span>
                    </div>

                    {{-- INFO USER --}}
                    <div class="border rounded-3 p-3 mb-4 bg-light">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Poin Anda</span>
                            <strong>{{ $pelanggan->total_poin }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span class="text-muted">Sisa setelah ditukar</span>
                            <strong class="text-success">
                                {{ $pelanggan->total_poin - $reward->syarat_poin }}
                            </strong>
                        </div>
                    </div>

                    {{-- ACTION --}}
                    <form 
                        method="POST" 
                        action="{{ route('pelanggan.loyalty-program.claim', $reward->id_program) }}"
                    >
                        @csrf

                        <button type="submit"
                            class="btn btn-warning w-100 fw-bold py-2 rounded-pill">
                            Tukar Sekarang
                        </button>
                    </form>

                    <a href="{{ route('pelanggan.loyalty-program.index') }}"
                       class="d-block mt-4 text-muted text-decoration-none">
                        ← Kembali ke Program Loyalty
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
