@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold mb-1">Penugasan Teknisi</h4>
    <p class="text-muted">Kelola data teknisi, penetapan teknisi, dan jadwal servis.</p>

    <div class="row g-3">
        @php
            $menus = [
                ['Data Teknisi', 'Melihat keahlian dan ketersediaan teknisi.', 'penugasan-teknisi.data-teknisi.index', 'bi-people'],
                ['Penetapan Teknisi', 'Menetapkan teknisi untuk permintaan servis.', 'penugasan-teknisi.penetapan.index', 'bi-person-check'],
                ['Jadwal Servis', 'Mengatur jadwal pemeriksaan dan pengerjaan.', 'penugasan-teknisi.jadwal.index', 'bi-calendar-week'],
                ['Tugas Teknisi', 'Melihat tugas dan jadwal berdasarkan akun teknisi.', 'penugasan-teknisi.tugas.index', 'bi-clipboard-check'],
            ];
        @endphp

        @foreach($menus as $menu)
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi {{ $menu[3] }} fs-2 text-success"></i>
                    <h6 class="fw-bold mt-3">{{ $menu[0] }}</h6>
                    <p class="text-muted small">{{ $menu[1] }}</p>
                    <a href="{{ route($menu[2]) }}" class="btn btn-success btn-sm mt-auto">Buka <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
