@extends('layouts.pelanggan')

@section('style')
<style>
    :root {
        --gold: #FFDB74;
        --gold-dark: #E6C769;
        --dark: #1F232B;
        --grey: #f2f2f2;
    }

    .layanan-card {
        background: white;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        transition: .2s;
        height: 100%;
    }

    .layanan-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    }

    .layanan-price {
        font-size: 22px;
        font-weight: 700;
        color: var(--gold-dark);
    }

    .btn-pilih {
        background: var(--gold);
        color: #000;
        font-weight: 600;
        border-radius: 10px;
        border: none;
        padding: 8px 16px;
        transition: .2s;
    }

    .btn-pilih:hover {
        background: var(--gold-dark);
        transform: translateY(-2px);
    }
</style>
@endsection


@section('navbar')
    @include('pelanggan.partials.navbar')
@endsection


@section('content')
<div class="container">

    <h3 class="fw-bold mb-4">Daftar Layanan</h3>

    <div class="row g-4">

        @foreach ($layanan as $item)
        <div class="col-md-4">
            <div class="layanan-card">

                <h5 class="fw-bold">{{ $item->nama_layanan }}</h5>

                <p class="text-muted" style="min-height:60px;">
                    {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>

                <div class="layanan-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>

                <p class="mt-2 mb-1">
                    ⏱ Durasi: <strong>{{ $item->durasi }} menit</strong>
                </p>
                <p class="mb-3">
                    ⭐ Poin didapat: <strong>{{ $item->poin_didapat }}</strong>
                </p>

                <a href="{{ route('pelanggan.reservasi.create', ['layanan' => $item->id_layanan]) }}"
                    class="btn btn-pilih w-100 mt-auto">
                    Pilih Layanan
                </a>

            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection
