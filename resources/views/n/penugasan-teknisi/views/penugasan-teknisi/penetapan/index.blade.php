@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold">Permintaan Servis Belum Ditugaskan</h4>
    <p class="text-muted">Daftar permintaan servis yang membutuhkan penetapan teknisi akan ditampilkan di sini.</p>
    <div class="alert alert-info">Query daftar permintaan menunggu penugasan akan disesuaikan dengan struktur service_assignments dan service_requests.</div>
</div>
@endsection
