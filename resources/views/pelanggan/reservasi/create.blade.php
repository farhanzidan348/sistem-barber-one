@extends('layouts.pelanggan')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
    .form-wrapper {
        background: #fff;
        padding: 24px;
        border-radius: 18px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    }
    .section-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .service-card {
        border: 2px solid #ddd;
        padding: 14px;
        border-radius: 14px;
        cursor: pointer;
        transition: .2s;
        text-align: center;
        font-weight: 600;
    }
    .service-card:hover {
        background: #eafff0;
        border-color: #198754;
    }
    .cart-item {
        background: #f5f5f5;
        padding: 10px 14px;
        border-radius: 12px;
        margin-bottom: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .remove-btn {
        color: red;
        cursor: pointer;
        font-size: 20px;
    }
    .time-box {
        padding: 10px;
        border-radius: 10px;
        border: 2px solid #d8ffd8;
        background: #e9ffe9;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: .2s;
    }
    .time-box:hover { transform: scale(1.05); }
    .time-unavailable {
        background: #ffe0e0 !important;
        border-color: #ffc0c0 !important;
        color: #b30000 !important;
        cursor: not-allowed !important;
        opacity: .7;
    }
    .time-past {
        background: #e0e0e0 !important;
        border-color: #cccccc !important;
        color: #555 !important;
        cursor: not-allowed !important;
        opacity: .8;
    }
    .time-selected {
        background: #198754 !important;
        border-color: #198754 !important;
        color: #fff !important;
    }
    #loadingJam {
        text-align: center;
        padding: 12px;
        font-weight: bold;
        color: #666;
        display: none;
    }
</style>

<h3 class="fw-bold mb-4">Buat Reservasi ✂️</h3>

<div class="form-wrapper">
<form method="POST" action="{{ route('pelanggan.reservasi.store') }}" id="formReservasi">
@csrf

<label class="section-title">Pilih Layanan</label>
<div class="row">
@foreach($layanans as $l)
<div class="col-6 col-md-4 mb-3">
    <div class="service-card"
        onclick="addToCart({{ $l->id_layanan }}, '{{ $l->nama_layanan }}', {{ $l->harga }}, {{ $l->durasi }})">
        {{ $l->nama_layanan }}<br>
        <small>Rp {{ number_format($l->harga) }}</small><br>
        <small class="text-muted">{{ $l->durasi }} menit</small>
    </div>
</div>
@endforeach
</div>

<label class="section-title mt-4">Layanan Dipilih</label>
<div id="cartList"></div>

<h5>Total Harga: <span id="totalHarga">Rp 0</span></h5>
<h5>Total Durasi: <span id="totalDurasi">0 menit</span></h5>
<h6 class="text-muted">Estimasi selesai: <span id="estimasiSelesai">-</span></h6>

<input type="hidden" name="layanan" id="layananTerpilih">

<label class="section-title mt-4">Tanggal Reservasi</label>
<input type="text" id="tanggal" name="tanggal_reservasi" class="form-control" required>

<div id="loadingJam">Memuat jam tersedia...</div>

<label class="section-title mt-4">Jam Reservasi</label>
<div class="row g-2" id="jamContainer"></div>

<input type="hidden" name="jam_reservasi" id="jamTerpilih">

<button type="submit" class="btn btn-success w-100 mt-4 fw-bold">
    Simpan Reservasi
</button>
</form>
</div>

<script>
let cart = [];

/* ADD CART */
function addToCart(id,nama,harga,durasi){
    if(cart.find(x=>x.id===id)){ alert("Layanan sudah dipilih!"); return; }
    cart.push({id,nama,harga,durasi});
    renderCart();
}

/* REMOVE */
function removeCart(id){
    cart = cart.filter(x=>x.id!==id);
    renderCart();
}

/* RENDER */
function renderCart(){
    let list=document.getElementById("cartList");
    list.innerHTML="";
    let total=0,totalDurasi=0;

    cart.forEach(i=>{
        total+=i.harga; totalDurasi+=i.durasi;
        list.innerHTML+=`
        <div class="cart-item">
            <span>${i.nama} — Rp ${i.harga.toLocaleString()}<br>
            <small>${i.durasi} menit</small></span>
            <span class="remove-btn" onclick="removeCart(${i.id})">&times;</span>
        </div>`;
    });

    document.getElementById("totalHarga").innerText="Rp "+total.toLocaleString();
    document.getElementById("totalDurasi").innerText=totalDurasi+" menit";
    document.getElementById("layananTerpilih").value=JSON.stringify(cart.map(i=>i.id));

    if(document.getElementById("tanggal").value){
        loadJam(document.getElementById("tanggal").value);
    }
}

/* DATE */
flatpickr("#tanggal",{
    minDate:"today",
    dateFormat:"Y-m-d",
    onChange:function(_,dateStr){ loadJam(dateStr); }
});

/* LOAD JAM */
function loadJam(tanggal){
    document.getElementById("loadingJam").style.display="block";
    document.getElementById("jamContainer").innerHTML="";

    fetch(`/pelanggan/reservasi/jam-terpakai?tanggal=${tanggal}`)
        .then(r=>{
            if(!r.ok) throw new Error("HTTP error");
            return r.json();
        })
        .then(data=>{
            generateJamUI(data.blocked);
            document.getElementById("loadingJam").style.display="none";
        })
        .catch(()=>{
            document.getElementById("loadingJam").style.display="none";
            document.getElementById("jamContainer").innerHTML =
                '<div class="text-center text-danger">Gagal memuat jam</div>';
        });
}

/* GENERATE JAM */
function generateJamUI(jamTerpakai){
    let c=document.getElementById("jamContainer");
    c.innerHTML="";

    if(cart.length === 0){
        c.innerHTML =
          '<div class="text-muted text-center">Pilih layanan terlebih dahulu</div>';
        return;
    }

    let totalDurasi=cart.reduce((a,b)=>a+b.durasi,0);
    let durasiJam=Math.ceil(totalDurasi/60);
    let today=new Date().toISOString().slice(0,10);
    let now=new Date().getHours();
    let t=document.getElementById("tanggal").value;

    for(let i=10;i<=23;i++){
        let jam=(i<10?"0":"")+i+":00";
        let box=document.createElement("div");
        box.className="col-3 col-md-2 time-box";
        box.innerText=jam;

        if(jamTerpakai.includes(jam)) box.classList.add("time-unavailable");
        if(t===today && i<=now) box.classList.add("time-past");

        for(let d=0;d<durasiJam;d++){
            let cek=(i+d<10?"0":"")+(i+d)+":00";
            if(jamTerpakai.includes(cek)) box.classList.add("time-unavailable");
        }

        box.onclick=()=>{
            if(box.classList.contains("time-unavailable")||box.classList.contains("time-past")) return;
            document.querySelectorAll(".time-box").forEach(el=>el.classList.remove("time-selected"));
            box.classList.add("time-selected");
            document.getElementById("jamTerpilih").value=jam;

            let est=new Date("2000-01-01 "+jam);
            est.setMinutes(est.getMinutes()+totalDurasi);
            document.getElementById("estimasiSelesai").innerText=est.toTimeString().slice(0,5);
        };

        c.appendChild(box);
    }
}

/* VALIDASI */
document.getElementById("formReservasi").onsubmit=function(e){
    if(!cart.length){ alert("Pilih minimal 1 layanan"); e.preventDefault(); }
    if(!document.getElementById("jamTerpilih").value){ alert("Pilih jam reservasi"); e.preventDefault(); }
};
</script>

@endsection
