@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold">Detail Tugas Servis</h4>
    <p class="text-muted">ID Penugasan: {{ $id }}</p>
    <div class="alert alert-info">Detail pelanggan, perangkat, keluhan, dan jadwal akan ditampilkan sesuai data penugasan.</div>
    <a href="{{ route('penugasan-teknisi.tugas.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
