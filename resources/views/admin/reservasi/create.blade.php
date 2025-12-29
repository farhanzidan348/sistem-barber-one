@extends('layouts.pelanggan')

@section('content')

{{-- FLATPICKR --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
/* =========================================================
RESERVASI CREATE — BARBER ONE UI
========================================================= */

.wrapper {
    background: #FFFFFF;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

/* TITLE */
.section-title {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 16px;
    color: #000814;
}

/* =======================
   SERVICE CARDS
======================= */
.service-card {
    border: 2px solid #e5e7eb;
    padding: 18px;
    border-radius: 14px;
    text-align: center;
    cursor: pointer;
    transition: .2s;
    font-weight: 600;
    background: #FFFFFF;
}

.service-card:hover {
    border-color: #FFC300;
    background: rgba(255, 195, 0, 0.12);
}

.service-card.active {
    background: linear-gradient(135deg, #FFC300, #FFD60A);
    border-color: #FFC300;
    color: #000814;
}

/* =======================
   TIME BOX
======================= */
.time-box {
    padding: 12px 18px;
    border-radius: 12px;
    background: rgba(255, 195, 0, 0.15);
    border: 2px solid rgba(255, 195, 0, 0.35);
    font-weight: 600;
    cursor: pointer;
    transition: .15s;
    text-align: center;
    color: #000814;
}

.time-box:hover {
    transform: scale(1.06);
    background: rgba(255, 195, 0, 0.25);
}

/* NOT AVAILABLE */
.time-unavailable {
    background: #f2f2f2 !important;
    border-color: #d1d5db !important;
    color: #9ca3af !important;
    cursor: not-allowed;
}

/* PASSED */
.time-passed {
    background: #e5e7eb !important;
    border-color: #cbd5e1 !important;
    color: #6b7280 !important;
    cursor: not-allowed;
}

/* SELECTED */
.time-selected {
    background: #003566 !important;
    border-color: #003566 !important;
    color: #ffffff !important;
}

/* =======================
   SELECTED SERVICE BADGE
======================= */
.selected-service {
    background: #003566;
    color: #ffffff;
    padding: 6px 12px;
    border-radius: 10px;
    margin-right: 6px;
    display: inline-block;
    font-weight: 600;
}
</style>

<h2 class="fw-bold mb-4">Buat Reservasi </h2>

<div class="wrapper">

    {{-- ALERT --}}
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <form action="{{ route('pelanggan.reservasi.store') }}" method="POST" id="formReservasi">
        @csrf

        {{-- ===================== NAMA PELANGGAN ===================== --}}
        <p><strong>Pelanggan:</strong> {{ auth('pelanggan')->user()->nama_pelanggan }}</p>

        {{-- ===================== 1. PILIH LAYANAN ===================== --}}
        <div class="mt-4">
            <label class="section-title">Pilih Layanan</label>

            <div class="row">
                @foreach($layanans as $l)
                    <div class="col-md-4 mb-3">
                        <div class="service-card" data-id="{{ $l->id_layanan }}">
                            {{ $l->nama_layanan }} <br>
                            <small>Rp {{ number_format($l->harga,0,',','.') }}</small>
                        </div>
                    </div>
                @endforeach
            </div>

            <input type="hidden" name="layanan" id="layananTerpilih">

            <div id="listLayanan" class="mt-2"></div>
        </div>

        {{-- ===================== 2. TANGGAL ===================== --}}
        <div class="mt-4">
            <label class="section-title">Tanggal Reservasi</label>

            <input type="text"
                   id="tanggal"
                   name="tanggal_reservasi"
                   class="form-control"
                   placeholder="Pilih tanggal"
                   required>
        </div>

        {{-- ===================== 3. JAM ===================== --}}
        <div class="mt-4">
            <label class="section-title">Jam Reservasi</label>
            <div class="row g-2" id="jamContainer"></div>
            <input type="hidden" name="jam_reservasi" id="jamTerpilih">
        </div>

        <button class="btn btn-success w-100 mt-4 py-2 fw-bold">Simpan Reservasi</button>

    </form>

</div>

{{-- ===================== JAVASCRIPT ===================== --}}
<script>

    /* ====== MULTI SELECT LAYANAN ====== */
    let layananSelected = [];

    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('click', () => {

            let id = card.dataset.id;

            if (layananSelected.includes(id)) {
                layananSelected = layananSelected.filter(x => x !== id);
                card.classList.remove('active');
            } else {
                layananSelected.push(id);
                card.classList.add('active');
            }

            document.getElementById("layananTerpilih").value = JSON.stringify(layananSelected);

            refreshLayananList();
        });
    });

    function refreshLayananList() {
        let box = document.getElementById("listLayanan");
        box.innerHTML = "";

        layananSelected.forEach(id => {
            let label = document.querySelector(`.service-card[data-id="${id}"]`).innerText;
            box.innerHTML += `<span class="selected-service">${label}</span>`;
        });
    }

    /* ====== DATE PICKER WITH MIN DATE ====== */
    flatpickr("#tanggal", {
        minDate: "today",
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr) {
            loadJam(dateStr);
        }
    });

    /* ====== LOAD JAM ====== */
    function loadJam(tanggal) {
        fetch(`/pelanggan/reservasi/jam-terpakai?tanggal=${tanggal}`)
            .then(res => res.json())
            .then(data => {
                generateJamUI(data, tanggal);
            });
    }

    /* ====== GENERATE JAM UI ====== */
    function generateJamUI(jamTerpakai, tanggal) {
        let container = document.getElementById('jamContainer');
        container.innerHTML = "";

        let now = new Date();
        let today = now.toISOString().slice(0,10);

        for (let i = 10; i <= 23; i++) {

            let jam = (i < 10 ? "0" + i : i) + ":00";

            let col = document.createElement('div');
            col.className = "col-md-2";

            let box = document.createElement('div');
            box.className = "time-box";
            box.innerText = jam;

            if (jamTerpakai.includes(jam)) {
                box.classList.add("time-unavailable");
            }

            if (tanggal === today && i <= now.getHours()) {
                box.classList.add("time-passed");
            }

            box.addEventListener('click', () => {
                if (box.classList.contains("time-unavailable") ||
                    box.classList.contains("time-passed")) return;

                document.querySelectorAll(".time-box")
                    .forEach(x => x.classList.remove("time-selected"));

                box.classList.add("time-selected");
                document.getElementById("jamTerpilih").value = jam;
            });

            col.appendChild(box);
            container.appendChild(col);
        }
    }

</script>

@endsection
