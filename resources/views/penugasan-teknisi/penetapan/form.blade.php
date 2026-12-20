@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold">Form Penetapan Teknisi</h4>
    <p class="text-muted">ID Permintaan Servis: {{ $id }}</p>
    <div class="alert alert-warning">Form pilihan teknisi dan proses simpan akan diaktifkan setelah struktur tabel penugasan serta keahlian teknisi dikonfirmasi.</div>
    <a href="{{ route('penugasan-teknisi.penetapan.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
