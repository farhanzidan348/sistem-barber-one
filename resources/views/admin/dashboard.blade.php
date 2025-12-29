@extends('layouts.app')
@section('content')

@include('admin.dashboard-sections.style')
<style>
/* ======================================================
   DASHBOARD FINAL – COLOR SYNC (BARBER ONE)
====================================================== */

:root {
    --dark: #000814;
    --dark-soft: #001D3D;
    --blue: #003566;
    --gold: #FFC300;
    --gold-soft: #FFD60A;
    --white: #FFFFFF;
    --light: #F8F9FA;
    --muted: #6c757d;

    --radius: 20px;
    --radius-sm: 12px;

    --shadow-sm: 0 6px 16px rgba(0,0,0,.08);
    --shadow-md: 0 10px 28px rgba(0,0,0,.10);
    --shadow-lg: 0 16px 40px rgba(0,0,0,.14);
}

/* ======================================================
   PAGE ANIMATION
====================================================== */
.fade-in {
    animation: fadeIn .45s ease forwards;
}
@keyframes fadeIn {
    from { opacity:0; transform:translateY(8px); }
    to { opacity:1; transform:none; }
}

/* ======================================================
   KPI BOX
====================================================== */
.stat-box {
    background: var(--white);
    border-radius: 22px;
    padding: 22px 24px;
    box-shadow: var(--shadow-md);
    cursor: pointer;
    transition: .35s ease;
    position: relative;
    overflow: hidden;
}

.stat-box::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.45), transparent);
    opacity: 0;
    transition: .35s;
}

.stat-box:hover::after { opacity: 1; }

.stat-box:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
}

/* KPI COLOR LINE */
.stat-box[data-type="reservasi"] { border-left: 6px solid var(--blue); }
.stat-box[data-type="walkin"] { border-left: 6px solid var(--gold); }
.stat-box[data-type="penukaran"] { border-left: 6px solid var(--gold-soft); }

/* ACTIVE KPI */
.stat-box.active {
    background: linear-gradient(135deg, #FFF4CC, #FFE082);
}

.stat-box.active h3,
.stat-box.active h6,
.stat-box.active small {
    color: var(--dark) !important;
}

/* TEXT */
.stat-box h6 {
    font-weight: 800;
    font-size: 12px;
    letter-spacing: .6px;
    color: var(--muted);
}

.stat-box h3 {
    font-size: 34px;
    font-weight: 900;
    margin: 6px 0;
}

.stat-box small {
    font-size: 13px;
    color: var(--muted);
}

/* ======================================================
   CARD (CHART / LIST)
====================================================== */
.card {
    border-radius: 22px;
    box-shadow: var(--shadow-md);
    border: none;
    background: var(--white);
    color: var(--dark);
}

/* ======================================================
   TABLE
====================================================== */
.table thead th {
    background: var(--gold);
    color: var(--dark);
    font-weight: 800;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: .4px;
}

.table tbody tr {
    transition: .2s;
}

.table tbody tr:hover {
    background: rgba(255, 214, 10, .18);
}

/* ======================================================
   DATE PICKER
====================================================== */
#tglPick {
    border-radius: 14px;
    font-weight: 600;
}

/* ======================================================
   TOP LIST
====================================================== */
#topPelangganList li {
    margin-bottom: 6px;
    font-weight: 600;
}
</style>



{{-- ================= PAGE HEADER ================= --}}
<div class="d-flex justify-content-between align-items-center mb-4 fade-in">
    <div>
        <h4 class="fw-bold mb-1" id="dashboardTitle">
            Dashboard
            <span class="text-muted fw-normal">
                — {{ \Carbon\Carbon::parse($today)->translatedFormat('d F Y') }}
            </span>
        </h4>
        <small class="text-muted">
            Ringkasan aktivitas operasional harian
        </small>
    </div>

    {{-- Quick Action --}}
    <button class="btn btn-warning px-4 fw-semibold shadow-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalWalkin">
        <i class="bi bi-plus-circle me-1"></i>
        Walk-in Poin
    </button>
</div>

{{-- ================= KPI ================= --}}
<div class="row g-4 mb-4 fade-in">

    <div class="col-md-4">
        <div class="stat-box active" data-type="reservasi">
            <div class="d-flex justify-content-between align-items-center">
                <h6>RESERVASI</h6>
                <i class="bi bi-calendar-check fs-3 opacity-25"></i>
            </div>
            <h3 id="kpi-reservasi">{{ $kpiReservasiHariIni }}</h3>
            <small>Hari ini</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-box" data-type="walkin">
            <div class="d-flex justify-content-between align-items-center">
                <h6>WALK-IN</h6>
                <i class="bi bi-person-walking fs-3 opacity-25"></i>
            </div>
            <h3 id="kpi-walkin">{{ $kpiWalkinHariIni }}</h3>
            <small>Poin masuk</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-box" data-type="penukaran">
            <div class="d-flex justify-content-between align-items-center">
                <h6>PENUKARAN</h6>
                <i class="bi bi-gift fs-3 opacity-25"></i>
            </div>
            <h3 id="kpi-penukaran">{{ $kpiPenukaranHariIni }}</h3>
            <small>Poin keluar</small>
        </div>
    </div>

</div>

{{-- ================= FILTER ================= --}}
<div class="mb-4 fade-in">
    <label class="fw-semibold me-2">Tanggal:</label>
    <input type="date"
           id="tglPick"
           class="form-control d-inline-block w-auto shadow-sm"
           value="{{ $today }}">
</div>

{{-- ================= CHART & INSIGHT ================= --}}
<div class="row g-4 mb-4 fade-in">

    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h5 id="chartTitle" class="fw-bold mb-3"></h5>
            <canvas id="mainChart" height="110"></canvas>
        </div>
    </div>

    <div class="col-lg-4">

        <div class="card p-3 mb-3">
            <h6 class="fw-bold mb-3">🔥 Layanan Terlaris</h6>
            <canvas id="topLayananChart" height="180"></canvas>
        </div>

        <div class="card p-3">
            <h6 class="fw-bold mb-2">🏆 Top Pelanggan</h6>
            <ol id="topPelangganList" class="mb-0 ps-3"></ol>
        </div>

    </div>
</div>

{{-- ================= TABLE ================= --}}
<div class="fade-in">
    <h5 class="fw-bold" id="tableTitle"></h5>
    <small class="text-muted">
        Data ditampilkan khusus untuk tanggal terpilih
    </small>

    <div class="card mt-2 p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead id="tableHead"></thead>
                <tbody id="tbody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ================= STATE ================= */
let mode = 'reservasi';
let chart = null;
let topLayananChart = null;

/* ================= ELEMENT ================= */
const dashboardTitle = document.getElementById('dashboardTitle');
const chartTitle = document.getElementById('chartTitle');
const tglPick = document.getElementById('tglPick');

const kpiReservasi = document.getElementById('kpi-reservasi');
const kpiWalkin = document.getElementById('kpi-walkin');
const kpiPenukaran = document.getElementById('kpi-penukaran');

const tableHead = document.getElementById('tableHead');
const tableTitle = document.getElementById('tableTitle');
const tbody = document.getElementById('tbody');
const topPelangganList = document.getElementById('topPelangganList');

const mainChartEl = document.getElementById('mainChart');
const topLayananChartEl = document.getElementById('topLayananChart');

/* ================= LABEL ================= */
const modeLabel = {
    reservasi: 'Reservasi',
    walkin: 'Walk-in',
    penukaran: 'Penukaran'
};

/* ================= UI ================= */
function setActiveKPI(type){
    document.querySelectorAll('.stat-box')
        .forEach(x => x.classList.remove('active'));
    document.querySelector(`.stat-box[data-type="${type}"]`)
        .classList.add('active');
}

function setChartTitleUI(date){
    chartTitle.innerText = `Statistik ${modeLabel[mode]} (${date})`;
}

/* ================= CHART ================= */
function initChart(){
    if(chart) chart.destroy();
    chart = new Chart(mainChartEl,{
        type:'bar',
        data:{labels:[],datasets:[{
            data:[],
            backgroundColor:'#ffc107',
            borderRadius:8,
            maxBarThickness:36
        }]},
        options:{
            plugins:{legend:{display:false}},
            scales:{
                x:{grid:{display:false}},
                y:{beginAtZero:true,ticks:{precision:0}}
            }
        }
    });
}

function initTopLayanan(labels=[],values=[]){
    if(topLayananChart) topLayananChart.destroy();
    topLayananChart = new Chart(topLayananChartEl,{
        type:'bar',
        data:{labels,datasets:[{
            data:values,
            backgroundColor:'#ffb703',
            borderRadius:8,
            maxBarThickness:40
        }]},
        options:{
            plugins:{legend:{display:false}},
            scales:{y:{beginAtZero:true,ticks:{precision:0}}}
        }
    });
}

/* ================= TABLE ================= */
function renderTableHead(){
    if(mode==='reservasi'){
        tableTitle.innerText='Daftar Reservasi Hari Ini';
        tableHead.innerHTML=`
            <tr>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>`;
    } else if(mode==='walkin'){
        tableTitle.innerText='Transaksi Walk-in Hari Ini';
        tableHead.innerHTML=`
            <tr>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Jam</th>
                <th>Poin</th>
                <th>Status</th>
            </tr>`;
    } else {
        tableTitle.innerText='Penukaran Poin Hari Ini';
        tableHead.innerHTML=`
            <tr>
                <th>Pelanggan</th>
                <th>Reward</th>
                <th>Jam</th>
                <th>Poin</th>
                <th>Status</th>
            </tr>`;
    }
}

/* ================= LOAD ================= */
async function loadData(){
    renderTableHead();
    const res = await fetch(`{{ route('admin.dashboard.filter') }}?tanggal=${tglPick.value}&type=${mode}`);
    const data = await res.json();

    dashboardTitle.innerHTML = `Dashboard <span class="text-muted fw-normal">— ${data.title}</span>`;
    setChartTitleUI(data.title);

    kpiReservasi.innerText=data.kpi.reservasi;
    kpiWalkin.innerText=data.kpi.walkin;
    kpiPenukaran.innerText=data.kpi.penukaran;

    initChart();
    chart.data.labels=data.labels;
    chart.data.datasets[0].data=data.values;
    chart.update();

    initTopLayanan(data.top_layanan.labels,data.top_layanan.values);

    topPelangganList.innerHTML=data.top_pelanggan.length
        ? data.top_pelanggan.map(p=>`<li>${p.nama} <b>(${p.total})</b></li>`).join('')
        : `<li class="text-muted">Belum ada data</li>`;

    tbody.innerHTML=data.rows.length
        ? data.rows.map(r=>`
            <tr>
                <td>${r.pelanggan}</td>
                <td>${r.layanan}</td>
                <td>${r.waktu}</td>
                <td>${r.total}</td>
                <td>${r.status}</td>
                ${mode==='reservasi'?`<td>${r.aksi??'-'}</td>`:''}
            </tr>`).join('')
        : `<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data</td></tr>`;
}

/* ================= EVENT ================= */
document.querySelectorAll('.stat-box').forEach(box=>{
    box.onclick=()=>{
        mode=box.dataset.type;
        setActiveKPI(mode);
        loadData();
    };
});
tglPick.onchange=loadData;

/* ================= INIT ================= */
initChart();
setActiveKPI(mode);
loadData();
</script>

@endsection
