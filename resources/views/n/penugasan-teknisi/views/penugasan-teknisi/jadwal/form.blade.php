@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold">Atur Jadwal Servis</h4>
    <p class="text-muted">ID Permintaan Servis: {{ $id }}</p>
    <div class="alert alert-warning">Form tanggal dan waktu akan dibuat setelah struktur tabel jadwal dikonfirmasi.</div>
    <a href="{{ route('penugasan-teknisi.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
