@extends('layouts.pelanggan')

@section('style')
<style>
.box-total {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(0,0,0,.08);
    text-align: center;
}
.btn-gold-big {
    background: var(--gold);
    border: none;
    width: 100%;
    padding: 14px;
    font-size: 18px;
    border-radius: 14px;
    font-weight: 700;
}
.section-title {
    font-weight: 800;
    margin-top: 30px;
}
</style>
@endsection

@section('content')

<h2 class="fw-bold">Poin Loyalty</h2>

{{-- TOTAL POIN --}}
<div class="box-total mt-3">
    <h4 class="fw-bold">Total Poin Kamu</h4>
    <h1 class="fw-bold text-warning" style="font-size:50px;">
        {{ $pel->total_poin }}
    </h1>
</div>

{{-- BUTTON TUKAR POIN --}}
<div class="mt-4">
    <a href="{{ route('pelanggan.poin.penukaran') }}" class="btn btn-gold-big">
        Tukar Poin
    </a>
</div>

{{-- AKTIVITAS TERBARU --}}
<h4 class="section-title">Aktivitas Terbaru</h4>

@if($aktivitas->isEmpty())
    <p class="text-muted">Belum ada aktivitas poin.</p>
@else
    @foreach($aktivitas as $a)
        <div class="card mb-2 p-3">
            <div class="fw-bold">{{ $a->deskripsi }}</div>
            <small>{{ $a->tanggal }}</small>

            @if($a->jenis === 'tambah')
                <div class="text-success fw-bold">+{{ $a->poin_perubahan }} poin</div>
            @else
                <div class="text-danger fw-bold">-{{ $a->poin_perubahan }} poin</div>
            @endif
        </div>
    @endforeach
@endif

{{-- LINK RIWAYAT --}}
<a href="{{ route('pelanggan.poin.riwayat') }}" class="btn btn-outline-dark mt-4 w-100">
    Lihat Semua Riwayat
</a>

@endsection
