
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('penugasan-teknisi.data.index') }}"
           class="text-success text-decoration-none">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Data Teknisi
        </a>

        <h3 class="fw-bold text-success mt-2">
            Detail Teknisi
        </h3>
        <p class="text-muted mb-0">
            Informasi profil, keahlian, ketersediaan, dan penugasan teknisi.
        </p>
    </div>

    <div class="row g-4">

        {{-- INFORMASI TEKNISI --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="rounded-circle bg-success-subtle text-success
                                d-flex align-items-center justify-content-center mb-3"
                         style="width:64px;height:64px;font-size:28px">
                        <i class="bi bi-person-workspace"></i>
                    </div>

                    <h4 class="fw-bold">
                        {{ $teknisi->name }}
                    </h4>

                    <div class="text-muted mb-3">
                        {{ $teknisi->email }}
                    </div>

                    <hr>

                    <p class="mb-3">
                        <strong>WhatsApp:</strong><br>
                        {{ $teknisi->whatsapp ?? '-' }}
                    </p>

                    <p class="mb-3">
                        <strong>Status Ketersediaan:</strong><br>

                        @if(($teknisi->availability_status ?? '') == 'tersedia')
                            <span class="badge text-bg-success">
                                Tersedia
                            </span>
                        @elseif(($teknisi->availability_status ?? '') == 'tidak_tersedia')
                            <span class="badge text-bg-danger">
                                Tidak Tersedia
                            </span>
                        @else
                            <span class="badge text-bg-warning">
                                Belum Diatur
                            </span>
                        @endif
                    </p>

                    <p class="mb-0">
                        <strong>Catatan Ketersediaan:</strong><br>
                        {{ $teknisi->availability_notes ?? '-' }}
                    </p>

                </div>
            </div>
        </div>

        <div class="col-lg-7">

            {{-- KEAHLIAN --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold text-success mb-3">
                        <i class="bi bi-tools me-2"></i>
                        Keahlian Teknisi
                    </h5>

                    @forelse($keahlian as $skill)

                        <div class="mb-3">
                            <span class="badge rounded-pill text-bg-success p-2">
                                {{ $skill->skill_name }}
                            </span>

                            @if(!empty($skill->skill_description))
                                <div class="small text-muted mt-2">
                                    {{ $skill->skill_description }}
                                </div>
                            @endif
                        </div>

                    @empty
                        <p class="text-muted mb-0">
                            Belum ada keahlian yang dicatat.
                        </p>
                    @endforelse

                </div>
            </div>

            {{-- PENUGASAN AKTIF --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between
                                align-items-center mb-3">

                        <h5 class="fw-bold text-success mb-0">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Penugasan Aktif
                        </h5>

                        <span class="badge text-bg-success rounded-pill">
                            {{ $penugasanAktif }} Tugas
                        </span>

                    </div>

                    @forelse(
                        $penugasan->whereNotIn(
                            'assignment_status',
                            ['selesai', 'dibatalkan']
                        ) as $tugas
                    )

                        <div class="border rounded-3 p-3 mb-3">

                            <div class="d-flex justify-content-between
                                        align-items-start flex-wrap gap-2">

                                <div class="fw-bold text-success">
                                    {{ $tugas->request_code }}
                                </div>

                                <span class="badge text-bg-light border">
                                    {{ ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $tugas->assignment_status
                                    )) }}
                                </span>

                            </div>

                            <div class="small text-muted mt-2">
                                <i class="bi bi-laptop me-1"></i>
                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $tugas->device_category
                                )) }}
                                -
                                {{ $tugas->device_brand }}
                                {{ $tugas->device_model }}
                            </div>

                            @if(!empty($tugas->assigned_at))
                                <div class="small text-muted mt-2">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Ditugaskan:
                                    {{ \Carbon\Carbon::parse($tugas->assigned_at)->format('d-m-Y H:i') }}
                                </div>
                            @endif

                        </div>

                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-clipboard-x text-muted"
                               style="font-size:35px"></i>

                            <p class="text-muted mt-2 mb-0">
                                Belum ada penugasan aktif.
                            </p>
                        </div>
                    @endforelse

                </div>
            </div>

            {{-- RIWAYAT PENUGASAN --}}
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold text-success mb-3">
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Penugasan
                    </h5>

                    @forelse(
                        $penugasan->whereIn(
                            'assignment_status',
                            ['selesai', 'dibatalkan']
                        ) as $riwayat
                    )

                        <div class="border rounded-3 p-3 mb-3">

                            <div class="d-flex justify-content-between
                                        align-items-start flex-wrap gap-2">

                                <strong>
                                    {{ $riwayat->request_code }}
                                </strong>

                                <span class="badge
                                    {{ $riwayat->assignment_status == 'selesai'
                                        ? 'text-bg-success'
                                        : 'text-bg-danger' }}">
                                    {{ ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $riwayat->assignment_status
                                    )) }}
                                </span>

                            </div>

                            <div class="small text-muted mt-2">
                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $riwayat->device_category
                                )) }}
                                -
                                {{ $riwayat->device_brand }}
                                {{ $riwayat->device_model }}
                            </div>

                        </div>

                    @empty
                        <p class="text-muted mb-0">
                            Belum ada riwayat penugasan.
                        </p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</div>

@include('penugasan-teknisi.notifikasi')
@endsection
