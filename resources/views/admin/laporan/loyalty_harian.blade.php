@extends('layouts.app')
@section('content')

<style>
/* === HIGHLIGHT TEXT === */
mark {
    padding: 0 .2rem;
    border-radius: .25rem;
    background: #FFD60A; /* soft gold */
    color: #000814;
}

/* === MINI CARD === */
.mini-card {
    border: 1px solid rgba(255, 195, 0, 0.35);
    background: #FFFFFF;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
    transition: .25s ease;
}

/* hover biar hidup dikit */
.mini-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0,0,0,.12);
}
</style>


<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Penukaran Poin Harian</h4>

    <a class="btn btn-warning"
       href="{{ route('admin.laporan.loyalty.harian.export.csv', ['tanggal'=>$tanggal]) }}">
      ⬇ Export Excel (CSV)
    </a>
  </div>

  {{-- TOP 5 --}}
  <div class="row g-2 mb-3">
    <div class="col-md-6">
      <div class="mini-card">
        <div class="fw-bold mb-2">Top 5 Pelanggan Penukar (Harian)</div>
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
        <div class="fw-bold mb-2">Top 5 Reward (Harian)</div>
        @if(!empty($topReward))
          <ol class="mb-0">
            @foreach($topReward as $t)
              <li>{{ $t['nama'] }} — <b>{{ $t['total'] }}</b> kali</li>
            @endforeach
          </ol>
        @else
          <div class="text-muted">Belum ada data.</div>
        @endif
      </div>
    </div>
  </div>

  {{-- FILTER --}}
  <div class="row g-2 mb-3">
    <div class="col-md-3">
      <label class="form-label">Tanggal</label>
      <input type="date" id="tanggal" class="form-control" value="{{ $tanggal }}">
    </div>

    <div class="col-md-4">
      <label class="form-label">Pelanggan</label>
      <input
        type="text"
        id="pelanggan"
        class="form-control"
        placeholder="Ketik nama pelanggan..."
        list="pelangganList"
        autocomplete="off"
      >
      <datalist id="pelangganList"></datalist>
      <small class="text-muted">Autocomplete aktif (AJAX).</small>
    </div>

    <div class="col-md-3">
      <label class="form-label">Jenis Reward</label>
      <select id="reward" class="form-control">
        <option value="">Semua</option>
        <option value="haircut">Haircut Gratis</option>
        <option value="diskon">Diskon Layanan</option>
        <option value="produk">Produk Gratis</option>
      </select>
    </div>

    <div class="col-md-2 d-flex align-items-end">
      <button class="btn btn-dark w-100" id="btnReset">Reset</button>
    </div>
  </div>

  {{-- TABLE --}}
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-warning">
        <tr>
          <th>Nama Pelanggan</th>
          <th>Poin Ditukar</th>
          <th>Sisa Poin</th>
          <th>Reward</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody id="tb">
        @forelse($data as $r)
        <tr>
          <td>{{ $r['pelanggan'] }}</td>
          <td>{{ $r['poin'] }}</td>
          <td>{{ $r['total'] }}</td>
          <td>{{ $r['deskripsi'] }}</td>
          <td>{{ $r['tanggal'] }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center text-muted">Tidak ada data</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <a href="{{ route('admin.dashboard') }}" class="btn btn-dark mt-2">← Kembali</a>
</div>

<script>
const elTanggal   = document.getElementById('tanggal');
const elPelanggan = document.getElementById('pelanggan');
const elReward    = document.getElementById('reward');
const elTb        = document.getElementById('tb');
const elList      = document.getElementById('pelangganList');

let typingTimer = null;

function escapeHtml(str){
  return (str ?? '').toString()
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'","&#039;");
}

function highlight(text, keyword){
  if(!keyword) return escapeHtml(text);
  const t = (text ?? '').toString();
  const k = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const re = new RegExp(k, 'ig');
  return escapeHtml(t).replace(re, (m)=>`<mark>${escapeHtml(m)}</mark>`);
}

async function load(){
  const tgl = elTanggal.value;
  const pel = elPelanggan.value.trim();
  const rew = elReward.value;

  const url = `{{ route('admin.laporan.loyalty.harian.filter') }}?tanggal=${encodeURIComponent(tgl)}&pelanggan=${encodeURIComponent(pel)}&reward=${encodeURIComponent(rew)}`;
  const res = await fetch(url);
  const data = await res.json();

  const rows = data.rows || [];

  if(!rows.length){
    elTb.innerHTML = `<tr><td colspan="5" class="text-center text-muted">Tidak ada data</td></tr>`;
    return;
  }

  elTb.innerHTML = rows.map(r => `
    <tr>
      <td>${highlight(r.pelanggan, pel)}</td>
      <td>${r.poin}</td>
      <td>${r.total}</td>
      <td>${escapeHtml(r.deskripsi)}</td>
      <td>${escapeHtml(r.tanggal)}</td>
    </tr>
  `).join('');
}

async function autocomplete(){
  const term = elPelanggan.value.trim();
  if(term.length < 2){
    elList.innerHTML = '';
    return;
  }
  const url = `{{ route('admin.laporan.pelanggan.search') }}?term=${encodeURIComponent(term)}`;
  const res = await fetch(url);
  const items = await res.json();
  elList.innerHTML = (items || []).map(n => `<option value="${escapeHtml(n)}"></option>`).join('');
}

elTanggal.addEventListener('change', load);
elReward.addEventListener('change', load);

elPelanggan.addEventListener('input', ()=>{
  clearTimeout(typingTimer);
  typingTimer = setTimeout(async ()=>{
    await autocomplete();
    await load();
  }, 250);
});

document.getElementById('btnReset').onclick = ()=>{
  elPelanggan.value = '';
  elReward.value = '';
  load();
};

load();
</script>

@endsection
