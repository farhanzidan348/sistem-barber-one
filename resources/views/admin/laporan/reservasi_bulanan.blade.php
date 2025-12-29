@extends('layouts.app')
@section('content')

<style>
/* === MINI CARD === */
.mini-card {
    border: 1px solid rgba(255, 195, 0, 0.35);
    background: #FFFFFF;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
    transition: .25s ease;
}

/* Hover effect biar hidup */
.mini-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0,0,0,.12);
}
</style>


<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Reservasi Bulanan</h4>

    <a class="btn btn-warning"
       id="btnExport"
       href="{{ route('admin.laporan.reservasi.bulanan.export.csv', ['bulan'=>$bulan,'tahun'=>$tahun,'status'=>$status]) }}">
      ⬇ Export Excel (CSV)
    </a>
  </div>

  {{-- ================= TOP 5 ================= --}}
  <div class="row g-2 mb-3">
    <div class="col-md-6">
      <div class="mini-card">
        <div class="fw-bold mb-2">Top 5 Pelanggan Reservasi (Bulanan)</div>
        @if(!empty($topPelanggan))
          <ol class="mb-0">
            @foreach($topPelanggan as $t)
              <li>{{ $t['nama'] }} — <b>{{ $t['total'] }}</b> kali</li>
            @endforeach
          </ol>
        @else
          <div class="text-muted">Belum ada data.</div>
        @endif
      </div>
    </div>

    <div class="col-md-6">
      <div class="mini-card">
        <div class="fw-bold mb-2">Top 5 Layanan (Bulanan)</div>
        @if(!empty($topLayanan))
          <ol class="mb-0">
            @foreach($topLayanan as $t)
              <li>{{ $t['nama'] }} — <b>{{ $t['total'] }}</b> kali</li>
            @endforeach
          </ol>
        @else
          <div class="text-muted">Belum ada data.</div>
        @endif
      </div>
    </div>
  </div>

  {{-- ================= FILTER ================= --}}
  <div class="row g-2 mb-3 align-items-end">
    <div class="col-md-2">
      <label class="form-label">Bulan</label>
      <select id="bulan" class="form-select">
        @for($m=1;$m<=12;$m++)
          <option value="{{ $m }}" {{ $m==$bulan?'selected':'' }}>
            {{ \Carbon\Carbon::create(null,$m,1)->translatedFormat('F') }}
          </option>
        @endfor
      </select>
    </div>

    <div class="col-md-2">
      <label class="form-label">Tahun</label>
      <select id="tahun" class="form-select">
        @for($y=now()->year-3;$y<=now()->year+1;$y++)
          <option value="{{ $y }}" {{ $y==$tahun?'selected':'' }}>{{ $y }}</option>
        @endfor
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select id="status" class="form-select">
        <option value="">Semua</option>
        <option value="selesai">Selesai</option>
        <option value="proses">Proses</option>
        <option value="batal">Batal</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Cari Pelanggan</label>
      <input type="text" id="pelanggan" class="form-control" placeholder="Nama pelanggan...">
    </div>

    <div class="col-md-2">
      <label class="form-label">Layanan</label>
      <select id="layanan" class="form-select">
        <option value="">Semua</option>
        @foreach($topLayanan as $l)
          <option value="{{ $l['nama'] }}">{{ $l['nama'] }}</option>
        @endforeach
      </select>
    </div>
  </div>

  {{-- ================= TABLE ================= --}}
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-warning">
        <tr>
          <th>Nama Pelanggan</th>
          <th>Layanan</th>
          <th>Tanggal</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="tb">
        @forelse($data as $r)
          <tr>
            <td>{{ $r['pelanggan'] }}</td>
            <td>{{ $r['layanan'] }}</td>
            <td>{{ $r['tanggal'] }}</td>
            <td>Rp {{ $r['total'] }}</td>
            <td><span class="badge bg-secondary">{{ $r['status'] }}</span></td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="text-end">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">← Kembali ke Dashboard</a>
  </div>
</div>

<script>
const elBulan     = document.getElementById('bulan');
const elTahun     = document.getElementById('tahun');
const elStatus    = document.getElementById('status');
const elPelanggan = document.getElementById('pelanggan');
const elLayanan   = document.getElementById('layanan');
const elTb        = document.getElementById('tb');
const exportBtn   = document.getElementById('btnExport');

elStatus.value = @json($status ?? '');

let debounceTimer = null;

function syncExport(){
  const q = new URLSearchParams({
    bulan: elBulan.value,
    tahun: elTahun.value,
    status: elStatus.value,
    pelanggan: elPelanggan.value,
    layanan: elLayanan.value
  });
  exportBtn.href = `{{ route('admin.laporan.reservasi.bulanan.export.csv') }}?${q.toString()}`;
}

async function load(){
  syncExport();

  const q = new URLSearchParams({
    bulan: elBulan.value,
    tahun: elTahun.value,
    status: elStatus.value,
    pelanggan: elPelanggan.value,
    layanan: elLayanan.value
  });

  const res = await fetch(`{{ route('admin.laporan.reservasi.bulanan.filter') }}?${q.toString()}`);
  const data = await res.json();
  const rows = data.rows || [];

  if(!rows.length){
    elTb.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>';
    return;
  }

  elTb.innerHTML = rows.map(r=>`
    <tr>
      <td>${r.pelanggan}</td>
      <td>${r.layanan}</td>
      <td>${r.tanggal}</td>
      <td>Rp ${r.total}</td>
      <td><span class="badge bg-secondary">${r.status}</span></td>
    </tr>
  `).join('');
}

// EVENT
elBulan.onchange   = load;
elTahun.onchange   = load;
elStatus.onchange  = load;
elLayanan.onchange = load;

elPelanggan.oninput = () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(load, 400);
};

load();
</script>


@endsection
