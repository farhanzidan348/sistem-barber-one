@extends('layouts.pelanggan')

@section('content')

<h3 class="fw-bold mb-4">Riwayat Reservasi ✂️</h3>

<div class="card shadow-lg border-0 rounded-4">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $r)
                <tr onclick="showDetail({{ $r->id_reservasi }})" style="cursor:pointer;">
                    <td class="fw-semibold">{{ $r->tanggal_reservasi }}</td>
                    <td>{{ $r->jam_reservasi }}</td>

                    <td>
                        <span class="badge 
                            @if($r->status=='selesai') bg-success
                            @elseif($r->status=='menunggu') bg-warning
                            @elseif($r->status=='batal') bg-danger
                            @else bg-secondary
                            @endif
                        ">
                            {{ $r->status }}
                        </span>
                    </td>

                    <td class="fw-bold text-dark">
                        Rp {{ number_format($r->total_harga) }}
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>


{{-- ===================== MODAL DETAIL ===================== --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header bg-dark text-white rounded-top">
        <h5 class="modal-title fw-bold">Detail Reservasi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">

        <div class="row mb-3">
            <div class="col-md-6">
                <p class="text-muted mb-1">Tanggal</p>
                <p id="dTanggal" class="fw-bold"></p>
            </div>
            <div class="col-md-6">
                <p class="text-muted mb-1">Jam</p>
                <p id="dJam" class="fw-bold"></p>
            </div>
        </div>

        <p class="text-muted mb-1">Status</p>
        <span id="dStatus" class="badge px-3 py-2 fs-6"></span>

        <hr>

        <h5 class="fw-bold mb-2">Layanan:</h5>
        <ul id="dLayanan" class="list-group mb-3"></ul>

        <h5 class="fw-bold">Total Durasi:
            <span id="dDurasi"></span> menit
        </h5>

        <h4 class="fw-bold">Total:
            <span id="dTotal" class="text-success"></span>
        </h4>

        <h6 class="text-muted">Estimasi selesai: <span id="dEstimasi"></span></h6>

        <div id="cancelContainer" class="mt-4"></div>

      </div>

    </div>
  </div>
</div>


{{-- ===================== SCRIPT DETAIL ===================== --}}
<script>
function showDetail(id) {

    fetch(`/pelanggan/reservasi/detail/${id}`)
        .then(res => res.json())
        .then(data => {

            document.getElementById("dTanggal").innerText = data.tanggal_reservasi;
            document.getElementById("dJam").innerText = data.jam_reservasi;
            document.getElementById("dTotal").innerText = "Rp " + Number(data.total_harga).toLocaleString();

            // STATUS BADGE
            const st = document.getElementById("dStatus");
            st.innerText = data.status;
            st.className = "badge px-3 py-2 fs-6";
            if (data.status=="menunggu") st.classList.add("bg-warning");
            else if (data.status=="selesai") st.classList.add("bg-success");
            else if (data.status=="batal") st.classList.add("bg-danger");
            else st.classList.add("bg-secondary");

            // LAYANAN
            let list = "";
            let totalDur = 0;

            data.detail.forEach(item => {
                totalDur += item.durasi;

                list += `
                    <li class="list-group-item d-flex justify-content-between">
                        <span>${item.layanan.nama_layanan} (${item.durasi} menit)</span>
                        <span>Rp ${Number(item.subtotal).toLocaleString()}</span>
                    </li>
                `;
            });

            document.getElementById("dLayanan").innerHTML = list;
            document.getElementById("dDurasi").innerText = totalDur;

            // Estimasi selesai
            let start = new Date("2000-01-01 " + data.jam_reservasi);
            start.setMinutes(start.getMinutes() + totalDur);

            document.getElementById("dEstimasi").innerText = 
                start.toTimeString().substring(0,5);

            // BATALKAN BUTTON
            let cancelBox = document.getElementById("cancelContainer");
            if (data.status === "menunggu") {
                cancelBox.innerHTML = `
                    <button class="btn btn-danger w-100 py-2 fw-bold"
                        onclick="batalkanReservasi(${id})">
                        Batalkan Reservasi
                    </button>`;
            } else {
                cancelBox.innerHTML = "";
            }

            new bootstrap.Modal(document.getElementById('modalDetail')).show();
        });
}

function batalkanReservasi(id) {
    if (!confirm("Yakin ingin membatalkan reservasi ini?")) return;

    fetch(`/pelanggan/reservasi/batal/${id}`, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        location.reload();
    });
}
</script>

@endsection
