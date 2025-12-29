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

/* Hover effect */
.mini-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0,0,0,.12);
}
</style>


<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Reservasi Harian</h4>

    <a class="btn btn-warning"
       id="btnExport"
       href="{{ route('admin.laporan.reservasi.harian.export.csv', ['tanggal'=>$tanggal, 'status'=>$status]) }}">
      ⬇ Export Excel (CSV)
    </a>
  </div>

  {{-- TOP 5 --}}
  <div class="row g-2 mb-3">
    <div class="col-md-6">
      <div class="mini-card">
        <div class="fw-bold mb-2">Top 5 Pelanggan Reservasi (Harian)</div>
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
        <div class="fw-bold mb-2">Top 5 Layanan (Harian)</div>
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

  <div class="row g-2 mb-3">
    <div class="col-md-3">
      <label class="form-label">Tanggal</label>
      <input type="date" id="tgl" class="form-control" value="{{ $tanggal }}">
    </div>
    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select id="status" class="form-control">
        <option value="">Semua</option>
        <option value="selesai">Selesai</option>
        <option value="proses">Proses</option>
        <option value="batal">Batal</option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-warning">
        <tr>
          <th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th>
        </tr>
      </thead>
      <tbody id="tb">
        @forelse($data as $r)
        <tr>
          <td>{{ $r['pelanggan'] }}</td>
          <td>{{ $r['layanan'] }}</td>
          <td>{{ $r['tanggal'] }}</td>
          <td>{{ $r['jam'] }}</td>
          <td>Rp {{ $r['total'] }}</td>
          <td><span class="badge bg-secondary">{{ $r['status'] }}</span></td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">← Kembali</a>
</div>

<script>
const elTgl = document.getElementById('tgl');
const elStatus = document.getElementById('status');
const elTb = document.getElementById('tb');
const exportBtn = document.getElementById('btnExport');

// set selected status dari server jika ada
elStatus.value = @json($status ?? '');

function syncExport(){
  const q = new URLSearchParams({tanggal: elTgl.value, status: elStatus.value});
  exportBtn.href = `{{ route('admin.laporan.reservasi.harian.export.csv') }}?${q.toString()}`;
}

async function load(){
  syncExport();

  const res = await fetch(`{{ route('admin.laporan.reservasi.harian.filter') }}?tanggal=${encodeURIComponent(elTgl.value)}&status=${encodeURIComponent(elStatus.value)}`);
  const data = await res.json();
  const rows = data.rows || [];

  if(!rows.length){
    elTb.innerHTML = `<tr><td colspan="6" class="text-center text-muted">Belum ada data</td></tr>`;
    return;
  }

  elTb.innerHTML = rows.map(r=>`
    <tr>
      <td>${r.pelanggan}</td><td>${r.layanan}</td>
      <td>${r.tanggal}</td><td>${r.jam}</td>
      <td>Rp ${r.total}</td><td><span class="badge bg-secondary">${r.status}</span></td>
    </tr>`).join('');
}

elTgl.onchange = load;
elStatus.onchange = load;

load();
</script>
@endsection
