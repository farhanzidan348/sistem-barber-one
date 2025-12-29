@extends('layouts.app')
@section('content')

<style>
/* =========================================================
DETAIL RESERVASI — BARBER ONE CLEAN UI
========================================================= */

.detail-wrapper{
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 80px;
}

/* ================= HEADER ================= */
.detail-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    margin-bottom:28px;
}

.detail-title h4{
    font-weight:800;
    margin-bottom:4px;
    color:#000814;
}
.detail-title small{
    color:#6c757d;
}

/* ================= STATUS BADGE ================= */
.status-badge{
    padding:10px 18px;
    border-radius:14px;
    font-weight:700;
    font-size:14px;
    letter-spacing:.4px;
}

/* Status color aligned with palette */
.status-menunggu{
    background:rgba(255, 195, 0, .25);
    color:#000814;
}
.status-hadir{
    background:rgba(0, 53, 102, .18);
    color:#003566;
}
.status-selesai{
    background:rgba(25, 135, 84, .18);
    color:#0f5132;
}
.status-batal{
    background:rgba(220, 53, 69, .18);
    color:#842029;
}

/* ================= CARD ================= */
.card-detail{
    background:#FFFFFF;
    border-radius:20px;
    border:none;
    box-shadow:0 10px 28px rgba(0,0,0,.08);
    padding:26px 28px;
    overflow:hidden;
}

.card-title{
    font-weight:700;
    margin-bottom:18px;
    display:flex;
    align-items:center;
    gap:10px;
    color:#000814;
}

/* ================= INFO LIST ================= */
.info-list{
    display:grid;
    grid-template-columns:160px auto;
    row-gap:12px;
    font-size:15px;
}
.info-list span{
    color:#6c757d;
    font-weight:600;
}

/* ================= SUMMARY ================= */
.summary-box{
    background:#f9fafb;
    border-radius:14px;
    padding:18px 20px;
    font-weight:600;
    color:#000814;
}

/* ================= TABLE ================= */
.table-detail{
    font-size:.95rem;
}
.table-detail thead th{
    background:#FFC300;
    color:#000814;
    font-weight:800;
    text-transform:uppercase;
    font-size:13px;
}
.table-detail tbody tr:hover{
    background:rgba(255, 214, 10, 0.18);
}

/* ================= STATUS FORM ================= */
.status-form select{
    border-radius:12px;
    padding:10px;
    font-weight:600;
    border:1px solid #e5e7eb;
}
.status-form select:focus{
    border-color:#FFC300;
    box-shadow:0 0 0 .2rem rgba(255,195,0,.35);
}

.btn-save-status{
    background:#003566;
    border:none;
    border-radius:14px;
    padding:10px 26px;
    font-weight:700;
    color:#ffffff;
}
.btn-save-status:hover{
    background:#FFD60A;
    color:#000814;
}
</style>

<div class="detail-wrapper">

    {{-- ================= HEADER ================= --}}
    <div class="detail-header">
        <div class="detail-title">
            <h4>Detail Reservasi</h4>
            <small>ID Reservasi: #{{ $reservasi->id_reservasi }}</small>
        </div>

        <span class="status-badge status-{{ $reservasi->status }}">
            {{ strtoupper($reservasi->status) }}
        </span>
    </div>

    {{-- ================= BACK BUTTON ================= --}}
    <div class="mb-4">
        <a href="{{ route('admin.reservasi.index') }}"
           class="btn btn-outline-dark btn-sm fw-semibold">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- ================= ALERT ================= --}}
    @foreach(['success','error','warning'] as $msg)
        @if(session($msg))
            <div class="alert alert-{{ $msg === 'success' ? 'success' : ($msg === 'error' ? 'danger' : 'warning') }} shadow-sm">
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    {{-- ================= GRID ATAS ================= --}}
    <div class="row g-4 mb-4">

        {{-- LEFT --}}
        <div class="col-lg-6">

            <div class="card-detail mb-4">
                <div class="card-title">
                    <i class="bi bi-person-circle"></i>
                    Informasi Pelanggan
                </div>

                <div class="info-list">
                    <span>Nama</span>
                    <div>{{ $reservasi->pelanggan->nama_pelanggan }}</div>

                    <span>Email</span>
                    <div>{{ $reservasi->pelanggan->email ?? '-' }}</div>

                    <span>No. Telepon</span>
                    <div>{{ $reservasi->pelanggan->no_telp }}</div>
                </div>
            </div>

            <div class="card-detail">
                <div class="card-title">
                    <i class="bi bi-calendar-event"></i>
                    Jadwal Reservasi
                </div>

                <div class="info-list">
                    <span>Tanggal</span>
                    <div>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d F Y') }}</div>

                    <span>Jam Mulai</span>
                    <div>{{ $reservasi->jam_reservasi }}</div>
                </div>
            </div>

        </div>

        {{-- RIGHT --}}
        <div class="col-lg-6">

            <div class="card-detail h-100">
                <div class="card-title">
                    <i class="bi bi-receipt"></i>
                    Ringkasan Reservasi
                </div>

                <div class="summary-box mb-3">
                    Total Harga
                    <div class="fs-3 fw-bold mt-1">
                        Rp {{ number_format($reservasi->total_harga,0,',','.') }}
                    </div>
                </div>

                <div class="summary-box">
                    Status Saat Ini
                    <div class="fw-bold text-capitalize mt-1">
                        {{ $reservasi->status }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ================= DETAIL LAYANAN (FULL WIDTH) ================= --}}
    <div class="card-detail mb-4">
        <div class="card-title">
            <i class="bi bi-scissors"></i>
            Detail Layanan
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-detail align-middle">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th width="140">Durasi</th>
                        <th width="200">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalDurasi = 0; @endphp
                    @foreach($reservasi->detail as $d)
                        @php $totalDurasi += $d->durasi; @endphp
                        <tr>
                            <td>{{ $d->layanan->nama_layanan }}</td>
                            <td>{{ $d->durasi }} menit</td>
                            <td>Rp {{ number_format($d->harga,0,',','.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="fw-bold bg-light">
                        <td colspan="3">
                            Total Durasi: {{ $totalDurasi }} menit —
                            Estimasi selesai:
                            {{ \Carbon\Carbon::parse($reservasi->jam_reservasi)->addMinutes($totalDurasi)->format('H:i') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= UPDATE STATUS ================= --}}
    <div class="card-detail">
        <div class="card-title">
            <i class="bi bi-flag"></i>
            Update Status Reservasi
        </div>

        @php $locked = in_array($reservasi->status,['selesai','batal']); @endphp

        <form action="{{ route('admin.reservasi.status',$reservasi->id_reservasi) }}"
              method="POST"
              class="status-form d-flex justify-content-between align-items-center">
            @csrf
            @method('PATCH')

            <select name="status"
                    class="form-select w-50"
                    {{ $locked ? 'disabled' : '' }}>
                <option value="menunggu" {{ $reservasi->status==='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="hadir" {{ $reservasi->status==='hadir'?'selected':'' }}>Hadir</option>
                <option value="selesai" {{ $reservasi->status==='selesai'?'selected':'' }}>Selesai</option>
                <option value="batal" {{ $reservasi->status==='batal'?'selected':'' }}>Batal</option>
            </select>

            @if(!$locked)
                <button class="btn-save-status">
                    <i class="bi bi-save"></i> Simpan
                </button>
            @else
                <span class="fw-semibold text-muted">
                    Status sudah final
                </span>
            @endif
        </form>
    </div>

</div>
@endsection
