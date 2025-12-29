@extends('layouts.pelanggan')

@section('content')
<div class="card shadow-sm p-4">

    <h4 class="fw-bold mb-3">Ubah Password</h4>

    <form method="POST" action="{{ route('pelanggan.profil.password.update') }}">
        @csrf

        <label>Password Baru</label>
        <input type="password" name="password" class="form-control mb-3">

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control mb-3">

        <button class="btn btn-dark">Perbarui</button>
    </form>

</div>
@endsection
