@extends('layouts.app')
@section('content')

<style>
/* ===============================
   LOYALTY REPORT – FINAL FIXED
================================ */

:root {
    --dark: #001d3d;
    --gold: #ffc300;
    --gold-soft: #ffd60a;
}

/* WRAPPER */
.report-wrapper {
    max-width: 1200px;
    margin: auto;
    padding-bottom: 80px;
}

/* HEADER */
.report-header h4 {
    font-weight: 800;
}
.report-header small {
    color: #6c757d;
}

/* FILTER */
.filter-card {
    background: linear-gradient(180deg, #001d3d, #002b5c);
    border-radius: 22px;
    padding: 26px;
    color: white;
    box-shadow: 0 12px 30px rgba(0,0,0,.35);
}

.filter-card label {
    font-weight: 600;
}

.filter-card input,
.filter-card select {
    border-radius: 12px;
}

.btn-filter {
    background: var(--gold);
    font-weight: 700;
    border-radius: 14px;
}
.btn-filter:hover {
    background: var(--gold-soft);
}

/* CARD */
.customer-card {
    background: #fff;
    border-radius: 22px;
    padding: 22px;
    margin-bottom: 22px;
    box-shadow: 0 12px 30px rgba(0,0,0,.12);
    cursor: pointer;
    transition: .25s;
}
.customer-card:hover {
    transform: translateY(-2px);
}

/* HEADER ROW */
.customer-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 800;
    font-size: 18px;
}

.total-point {
    font-weight: 700;
}

/* DETAIL */
.customer-detail {
    display: none;
    margin-top: 20px;
    animation: fade .25s ease;
}

.customer-card.active .customer-detail {
    display: block;
}

@keyframes fade {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: none; }
}

/* TABLE */
.table thead th {
    background: var(--gold);
    font-size: 13px;
    font-weight: 800;
}

.table tbody tr:hover {
    background: #fff6d6;
}

.text-plus {
    color: #198754;
    font-weight: 700;
}
.text-minus {
    color: #dc3545;
    font-weight: 700;
}
</style>

<div class="report-wrapper">

    {{-- HEADER --}}
    <div class="report-header mb-4">
        <h4>Laporan Poin Loyalty</h4>
        <small>Rekap seluruh transaksi poin pelanggan</small>
    </div>

    {{-- FILTER --}}
    <form method="GET" class="filter-card mb-4">
        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label>Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">Semua</option>
                    @for($i=1;$i<=12;$i++)
                        <option value="{{ $i }}" {{ $bulan==$i?'selected':'' }}>
                            {{ DateTime::createFromFormat('!m',$i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2">
                <label>Tahun</label>
                <select name="tahun" class="form-select">
                    @for($y = now()->year; $y >= now()->year-3; $y--)
                        <option value="{{ $y }}" {{ $tahun==$y?'selected':'' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2">
                <label>Sumber</label>
                <select name="sumber" class="form-select">
                    <option value="">Semua</option>
                    <option value="reservasi" {{ $sumber=='reservasi'?'selected':'' }}>Reservasi</option>
                    <option value="walkin" {{ $sumber=='walkin'?'selected':'' }}>Walk-in</option>
                    <option value="penukaran" {{ $sumber=='penukaran'?'selected':'' }}>Penukaran</option>
                </select>
            </div>

            <div class="col-md-3">
                <label>Nama Pelanggan</label>
                <input type="text" name="pelanggan" value="{{ $pelanggan }}" class="form-control">
            </div>

            <div class="col-md-12 d-flex gap-2 justify-content-end mt-3">
                <button class="btn btn-filter px-4">
                    🔍 Terapkan
                </button>

                <a href="{{ route('admin.laporan.loyalty.export', request()->query()) }}"
                   class="btn btn-success px-4">
                    ⬇ Export CSV
                </a>
            </div>
        </div>
    </form>

    {{-- DATA --}}
    @forelse($ringkas as $r)
        <div class="customer-card" onclick="toggleDetail(this)">
            <div class="customer-header">
                <span>{{ $r['nama'] }}</span>
                <span class="total-point">{{ $r['total_poin'] }} poin</span>
            </div>

            <div class="customer-detail">

                {{-- POIN MASUK --}}
                <h6 class="mt-3 text-success">+ Poin Masuk</h6>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Sumber</th>
                            <th class="text-end">Poin</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailMasuk[$r['id_pelanggan']] ?? [] as $m)
                            <tr>
                                <td>{{ $m['sumber'] }}</td>
                                <td class="text-end text-plus">+{{ $m['poin'] }}</td>
                                <td>{{ $m['tanggal'] }}</td>
                                <td>{{ $m['jam'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center">Tidak ada poin masuk</td></tr>
                        @endforelse
                    </tbody>
                </table>

              {{-- PENUKARAN --}}
<h6 class="mt-4 text-danger">− Penukaran Poin</h6>
<table class="table table-sm">
    <thead>
        <tr>
            <th>Program</th>
            <th class="text-end">Poin</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($detailKeluar[$r['id_pelanggan']] ?? [] as $k)
            <tr>
                <td>{{ $k['program'] }}</td>

                <td class="text-end text-minus">
                    -{{ $k['poin'] }}
                </td>

                <td>{{ $k['tanggal'] }}</td>
                <td>{{ $k['jam'] }}</td>

                {{-- STATUS --}}
                <td>
                    @if($k['status_penggunaan'] === 'belum')
                        <span class="badge bg-warning text-dark">
                            Belum Digunakan
                        </span>
                    @else
                        <span class="badge bg-success">
                            Sudah Digunakan
                        </span>
                    @endif
                </td>

                {{-- AKSI ADMIN --}}
                <td class="text-center">
                    @if($k['status_penggunaan'] === 'belum')
<form action="{{ route('admin.laporan.poin.penukaran.gunakan', $k['id_transaksi']) }}"
      method="POST"
      onsubmit="return confirm('Tandai reward ini sebagai sudah digunakan?')">
    @csrf
    @method('PATCH')
    <button class="btn btn-sm btn-success">
        ✔ Gunakan
    </button>
</form>
@else
<span class="badge bg-success">Sudah Digunakan</span>
@endif

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-muted text-center">
                    Tidak ada penukaran
                </td>
            </tr>
        @endforelse
    </tbody>
</table>


            </div>
        </div>
    @empty
        <div class="text-center text-muted py-5">
            Tidak ada data.
        </div>
    @endforelse
</div>

<script>
function toggleDetail(el) {
    el.classList.toggle('active');
}
</script>

@endsection
