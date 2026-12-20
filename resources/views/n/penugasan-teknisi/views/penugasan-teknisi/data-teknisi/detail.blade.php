@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold">Detail Teknisi</h4>
    <p class="text-muted">ID Teknisi: {{ $id }}</p>
    <div class="alert alert-info">Detail keahlian, status ketersediaan, dan jumlah tugas akan dihubungkan setelah struktur tabel dikonfirmasi.</div>
    <a href="{{ route('penugasan-teknisi.data-teknisi.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
