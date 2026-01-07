@extends('layouts.pelanggan')

@section('body-class', 'page-reservasi')

@section('content')

<div class="page-reservasi-wrapper container py-5">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
/* =====================================================
   GLOBAL WRAPPER
===================================================== */
.page-reservasi-wrapper {
    max-width: 1200px;
    margin: auto;
}

/* =====================================================
   MAIN CARD
===================================================== */
.form-wrapper {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
    padding: 40px;
    border-radius: 28px;
    box-shadow: 0 20px 50px rgba(0,0,0,.08);
    border: 1px solid #eef2f7;
}

/* =====================================================
   SECTION TITLE
===================================================== */
.section-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 16px;
    color: #111827;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title::before {
    content: "";
    width: 6px;
    height: 24px;
    border-radius: 10px;
    background: linear-gradient(180deg, #16a34a, #22c55e);
}

/* =====================================================
   SERVICE CARD
===================================================== */
.service-card {
    border-radius: 20px;
    padding: 22px;
    background: #ffffff;
    border: 2px solid #e5e7eb;
    text-align: center;
    cursor: pointer;
    transition: all .3s ease;
    height: 100%;
}

.service-card:hover {
    transform: translateY(-6px);
    border-color: #16a34a;
    box-shadow: 0 12px 30px rgba(22,163,74,.25);
    background: linear-gradient(145deg, #ecfdf5, #ffffff);
}

/* =====================================================
   CART ITEM
===================================================== */
.cart-item {
    background: linear-gradient(145deg, #f9fafb, #ffffff);
    padding: 14px 18px;
    border-radius: 16px;
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e5e7eb;
    transition: .2s;
}

.cart-item:hover {
    transform: scale(1.01);
}

.remove-btn {
    color: #dc2626;
    font-size: 22px;
    cursor: pointer;
    transition: .2s;
}

.remove-btn:hover {
    transform: scale(1.3);
}

/* =====================================================
   TIME SLOT
===================================================== */
.time-box {
    padding: 14px 10px;
    border-radius: 16px;
    border: 2px solid #dcfce7;
    background: #ecfdf5;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: .25s ease;
}

.time-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(22,163,74,.3);
}

.time-unavailable {
    background: #fee2e2 !important;
    border-color: #fecaca !important;
    color: #991b1b !important;
    cursor: not-allowed !important;
}

.time-past {
    background: #e5e7eb !important;
    border-color: #d1d5db !important;
    color: #6b7280 !important;
}

.time-selected {
    background: linear-gradient(135deg, #16a34a, #22c55e) !important;
    border-color: #16a34a !important;
    color: #fff !important;
    box-shadow: 0 8px 18px rgba(22,163,74,.45);
}

/* =====================================================
   LOADING
===================================================== */
#loadingJam {
    text-align: center;
    padding: 12px;
    font-weight: 600;
    color: #6b7280;
}

/* =====================================================
   BUTTON
===================================================== */
button[type="submit"] {
    border-radius: 16px;
    font-size: 16px;
    letter-spacing: .5px;
}
</style>

<h3 class="fw-bold mb-4">✨ Buat Reservasi</h3>

<div class="form-wrapper">
<form method="POST" action="{{ route('pelanggan.reservasi.store') }}" id="formReservasi">
@csrf

{{-- PILIH LAYANAN --}}
<label class="section-title">Pilih Layanan</label>

<div class="row g-3">
@foreach($layanans as $l)
<div class="col-12 col-md-4">
    <div class="service-card"
        onclick="addToCart({{ $l->id_layanan }}, '{{ $l->nama_layanan }}', {{ $l->harga }}, {{ $l->durasi }})">
        <div class="fw-semibold fs-5">{{ $l->nama_layanan }}</div>
        <small class="text-muted">Rp {{ number_format($l->harga) }}</small><br>
        <small class="text-muted">{{ $l->durasi }} menit</small>
    </div>
</div>
@endforeach
</div>

{{-- CART --}}
<label class="section-title mt-4">Layanan Dipilih</label>
<div id="cartList"></div>

<div class="mt-3">
    <h6>Total Harga: <strong id="totalHarga">Rp 0</strong></h6>
    <h6>Total Durasi: <strong id="totalDurasi">0 menit</strong></h6>
    <small class="text-muted">Estimasi selesai: <span id="estimasiSelesai">-</span></small>
</div>

<input type="hidden" name="layanan" id="layananTerpilih">

{{-- TANGGAL --}}
<label class="section-title mt-4">Tanggal Reservasi</label>
<input type="text" id="tanggal" name="tanggal_reservasi" class="form-control" required>

<div id="loadingJam" class="mt-2"></div>

{{-- JAM --}}
<label class="section-title mt-4">Jam Reservasi</label>
<div class="row g-2" id="jamContainer"></div>

<input type="hidden" name="jam_reservasi" id="jamTerpilih">

<button type="submit" class="btn btn-success w-100 mt-4 py-3 fw-bold">
    Simpan Reservasi
</button>

</form>
</div>


<script>
let cart = [];

function addToCart(id, nama, harga, durasi) {
    if (cart.find(x => x.id === id)) {
        alert("Layanan sudah dipilih!");
        return;
    }
    cart.push({ id, nama, harga, durasi });
    renderCart();
}

function removeCart(id) {
    cart = cart.filter(x => x.id !== id);
    renderCart();
}

function renderCart() {
    const list = document.getElementById("cartList");
    list.innerHTML = "";

    let total = 0;
    let totalDurasi = 0;

    cart.forEach(i => {
        total += i.harga;
        totalDurasi += i.durasi;

        list.innerHTML += `
        <div class="cart-item">
            <span>${i.nama} — Rp ${i.harga.toLocaleString()}<br>
            <small>${i.durasi} menit</small></span>
            <span class="remove-btn" onclick="removeCart(${i.id})">&times;</span>
        </div>`;
    });

    document.getElementById("totalHarga").innerText = "Rp " + total.toLocaleString();
    document.getElementById("totalDurasi").innerText = totalDurasi + " menit";
    document.getElementById("layananTerpilih").value = JSON.stringify(cart.map(i => i.id));

    if (document.getElementById("tanggal").value) {
        loadJam(document.getElementById("tanggal").value);
    }
}

flatpickr("#tanggal", {
    minDate: "today",
    dateFormat: "Y-m-d",
    onChange: (_, dateStr) => loadJam(dateStr)
});

function loadJam(tanggal) {
    document.getElementById("loadingJam").style.display = "block";
    document.getElementById("jamContainer").innerHTML = "";

    fetch(`/pelanggan/reservasi/jam-terpakai?tanggal=${tanggal}`)
        .then(res => res.json())
        .then(data => {
            generateJamUI(data.blocked);
            document.getElementById("loadingJam").style.display = "none";
        });
}

function generateJamUI(jamTerpakai) {
    const container = document.getElementById("jamContainer");
    container.innerHTML = "";

    if (!cart.length) {
        container.innerHTML = `<div class="text-muted text-center">Pilih layanan terlebih dahulu</div>`;
        return;
    }

    let totalDurasi = cart.reduce((a, b) => a + b.durasi, 0);
    let durasiJam = Math.ceil(totalDurasi / 60);
    let today = new Date().toISOString().slice(0, 10);
    let now = new Date().getHours();
    let selectedDate = document.getElementById("tanggal").value;

    for (let i = 10; i <= 23; i++) {
        let jam = (i < 10 ? "0" : "") + i + ":00";
        let box = document.createElement("div");
        box.className = "col-3 col-md-2 time-box";
        box.innerText = jam;

        if (jamTerpakai.includes(jam)) box.classList.add("time-unavailable");
        if (selectedDate === today && i <= now) box.classList.add("time-past");

        for (let d = 0; d < durasiJam; d++) {
            let cek = (i + d < 10 ? "0" : "") + (i + d) + ":00";
            if (jamTerpakai.includes(cek)) box.classList.add("time-unavailable");
        }

        box.onclick = () => {
            if (box.classList.contains("time-unavailable") || box.classList.contains("time-past")) return;

            document.querySelectorAll(".time-box").forEach(el => el.classList.remove("time-selected"));
            box.classList.add("time-selected");

            document.getElementById("jamTerpilih").value = jam;

            let est = new Date("2000-01-01 " + jam);
            est.setMinutes(est.getMinutes() + totalDurasi);
            document.getElementById("estimasiSelesai").innerText = est.toTimeString().slice(0, 5);
        };

        container.appendChild(box);
    }
}

document.getElementById("formReservasi").onsubmit = function (e) {
    if (!cart.length) {
        alert("Pilih minimal 1 layanan");
        e.preventDefault();
    }

    if (!document.getElementById("jamTerpilih").value) {
        alert("Pilih jam reservasi");
        e.preventDefault();
    }
};
</script>

</div>
@endsection
