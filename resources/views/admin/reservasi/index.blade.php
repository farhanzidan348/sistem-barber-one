@extends('layouts.app')
@section('content')

{{-- ============================================================
PAGE HEADER
============================================================ --}}
<div class="mb-4">
    <div class="d-flex flex-column gap-1">
        <h4 class="fw-bold mb-0">Manajemen Reservasi</h4>
        <small class="text-muted">
            Daftar seluruh reservasi pelanggan yang masuk ke sistem
        </small>
    </div>
</div>

{{-- ============================================================
FLASH MESSAGE
============================================================ --}}
@if(session('success'))
    <div class="alert alert-success shadow-sm mb-4">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger shadow-sm mb-4">
        <i class="bi bi-exclamation-triangle me-1"></i>
        {{ session('error') }}
    </div>
@endif

{{-- ============================================================
FILTER SECTION
============================================================ --}}
<div class="card filter-card p-4 mb-4">
    <form action="{{ route('admin.reservasi.index') }}" method="GET">
        <div class="row g-3 align-items-end">

            {{-- TANGGAL --}}
            <div class="col-md-3">
                <label class="fw-semibold mb-1">Tanggal</label>
                <input type="date"
                       name="tanggal"
                       value="{{ request('tanggal') }}"
                       class="form-control">
            </div>

            {{-- BULAN --}}
            <div class="col-md-3">
                <label class="fw-semibold mb-1">Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">Semua Bulan</option>
                    @foreach(range(1,12) as $b)
                        <option value="{{ $b }}" {{ request('bulan') == $b ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TAHUN --}}
            <div class="col-md-2">
                <label class="fw-semibold mb-1">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($t = date('Y'); $t >= 2020; $t--)
                        <option value="{{ $t }}" {{ request('tahun', date('Y')) == $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endfor
                </select>
            </div>

            {{-- SEARCH --}}
            <div class="col-md-4">
                <label class="fw-semibold mb-1">Cari Pelanggan</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Nama pelanggan..."
                       value="{{ request('search') }}">
            </div>

            {{-- BUTTON --}}
            <div class="col-12 d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-warning px-4 fw-semibold">
                    <i class="bi bi-search me-1"></i>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.reservasi.index') }}"
                   class="btn btn-dark px-4">
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

{{-- ============================================================
TABLE WRAPPER
============================================================ --}}
<div class="card p-0 overflow-hidden">

    {{-- TABLE HEADER INFO --}}
    <div class="px-4 py-3 border-bottom bg-light d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0">Data Reservasi</h6>
            <small class="text-muted">
                Menampilkan hasil sesuai filter yang dipilih
            </small>
        </div>

        <div class="text-muted small">
            Total: <b>{{ $data->count() }}</b> reservasi
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Pelanggan</th>
                    <th width="140">Tanggal</th>
                    <th width="120">Jam</th>
                    <th width="160">Total</th>
                    <th width="130">Status</th>
                    <th width="220" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($data as $r)
                <tr>

                    {{-- ID --}}
                    <td class="fw-semibold text-muted">
                        #{{ $r->id_reservasi }}
                    </td>

                    {{-- PELANGGAN --}}
                    <td>
                        <div class="fw-semibold">
                            {{ $r->pelanggan->nama_pelanggan ?? '-' }}
                        </div>
                        <small class="text-muted">
                            {{ $r->pelanggan->no_hp ?? '' }}
                        </small>
                    </td>

                    {{-- TANGGAL --}}
                    <td>
                        {{ \Carbon\Carbon::parse($r->tanggal_reservasi)->format('d M Y') }}
                    </td>

                    {{-- JAM --}}
                    <td>
                        {{ $r->jam_reservasi }}
                    </td>

                    {{-- TOTAL --}}
                    <td class="fw-semibold">
                        Rp {{ number_format($r->total_harga,0,',','.') }}
                    </td>

                    {{-- STATUS --}}
                    <td>
                        @if($r->status === 'menunggu')
                            <span class="badge bg-secondary px-3 py-2">
                                Menunggu
                            </span>
                        @elseif($r->status === 'hadir')
                            <span class="badge bg-primary px-3 py-2">
                                Hadir
                            </span>
                        @elseif($r->status === 'selesai')
                            <span class="badge bg-success px-3 py-2">
                                Selesai
                            </span>
                        @elseif($r->status === 'batal')
                            <span class="badge bg-danger px-3 py-2">
                                Batal
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">

                            <a href="{{ route('admin.reservasi.detail', $r->id_reservasi) }}"
                               class="btn btn-sm btn-outline-dark fw-semibold">
                                <i class="bi bi-eye"></i>
                                Detail
                            </a>

                            {{-- LOCKED ACTION --}}
                            @if($r->status === 'menunggu')
                                <button class="btn btn-sm btn-secondary" disabled
                                        title="Ubah status melalui Dashboard atau Detail">
                                    HADIR
                                </button>
                            @endif

                            @if($r->status === 'hadir')
                                <button class="btn btn-sm btn-success" disabled
                                        title="Ubah status melalui Dashboard atau Detail">
                                    SELESAI
                                </button>
                            @endif

                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Tidak ada reservasi ditemukan
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
