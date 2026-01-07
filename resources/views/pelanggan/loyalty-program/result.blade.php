@extends('layouts.pelanggan')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body text-center p-5">

                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:60px;"></i>
                    </div>

                    <h4 class="fw-bold mb-2">Penukaran Berhasil 🎉</h4>
                    <p class="text-muted mb-4">
                        Terima kasih, poin kamu berhasil ditukarkan.
                    </p>

                    <hr>

                    <div class="text-start mt-4">
                        <p><strong>Nama Pelanggan:</strong> {{ $pelanggan->nama_pelanggan }}</p>
                        <p><strong>Reward:</strong> {{ $transaksi->deskripsi }}</p>
                        <p><strong>Poin Digunakan:</strong> -{{ $transaksi->poin_perubahan }}</p>
                        <p><strong>Tanggal:</strong> {{ $transaksi->tanggal }}</p>
                        <p><strong>Jam:</strong> {{ $transaksi->jam }}</p>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <a href="{{ route('pelanggan.loyalty-program.index') }}" 
                           class="btn btn-secondary rounded-pill px-4">
                            Kembali
                        </a>

                        <button onclick="window.print()" 
                            class="btn btn-warning rounded-pill px-4">
                            Cetak
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
