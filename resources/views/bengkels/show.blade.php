@extends('layouts.app')

@section('title', $bengkel->nama . ' - Detail Bengkel')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@php
    $sisaKuota = $bengkel->sisaKuotaHariIni();
    $kuotaTerpakai = $bengkel->kuotaTerpakaiHariIni();
    $persenKuota = $bengkel->kuota_harian > 0 ? min(100, round(($kuotaTerpakai / $bengkel->kuota_harian) * 100)) : 0;
    $bisaBooking = $bengkel->is_open && $sisaKuota > 0;

    // Format nomor telepon ke link WhatsApp (08xxx -> 628xxx)
    $waNumber = preg_replace('/[^0-9]/', '', $bengkel->telepon ?? '');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text=" . urlencode("Halo {$bengkel->nama}, saya ingin bertanya mengenai servis laptop di TechCare.") : null;

    // Ambil daftar layanan jika relasi tersedia
    $layananList = method_exists($bengkel, 'services') ? $bengkel->services : collect();
@endphp

<style>
    /* Pastikan konten bengkel tidak menimpa z-index sidebar & topbar */
    .bengkel-detail-wrapper {
        position: relative;
        z-index: 1;
    }
    .bengkel-cover-banner {
        position: relative;
        height: 155px;
        background: linear-gradient(135deg, #1e293b 0%, #2b3a67 55%, #3f6ad8 100%);
        overflow: hidden;
    }
    .bengkel-cover-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.24;
        filter: blur(2px);
        transform: scale(1.04);
    }
    .bengkel-cover-shade {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.15) 0%, rgba(15, 23, 42, 0.65) 100%);
    }
    .bengkel-photo-box {
        position: relative;
        margin-top: -64px;
        z-index: 2;
        flex-shrink: 0;
    }
    .bengkel-photo-thumb {
        width: 124px;
        height: 124px;
        object-fit: cover;
        border-radius: 0.85rem;
        border: 4px solid #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.15);
        background-color: #f8f9fa;
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .bengkel-photo-thumb:hover {
        transform: scale(1.03);
    }

    /* Kartu Statistik (Light Mode Default) */
    .info-stat-tile {
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 0.75rem;
        padding: 1rem 1.15rem;
        height: 100%;
        background-color: rgba(248, 250, 252, 0.85);
        transition: all 0.2s ease;
    }
    .info-stat-tile:hover {
        background-color: #ffffff;
        border-color: rgba(63, 106, 216, 0.35);
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    .info-tile-label {
        color: #64748b;
        font-size: 0.78rem;
        display: block;
    }
    .info-tile-value {
        color: #0f172a;
        font-weight: 700;
        font-size: 1rem;
        display: block;
    }
    .info-tile-icon {
        width: 40px;
        height: 40px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .kuota-badge-pill {
        background-color: rgba(59, 130, 246, 0.12);
        color: #2563eb;
        border: 1px solid rgba(59, 130, 246, 0.28);
        font-weight: 600;
        font-size: 0.72rem;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
    }
    .kuota-progress-wrap {
        height: 6px;
        background-color: rgba(15, 23, 42, 0.08);
    }
    .pulse-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        background-color: currentColor;
    }
    .service-card-item {
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 0.75rem;
        padding: 1.15rem;
        height: 100%;
        background-color: #ffffff;
        transition: all 0.2s ease;
    }
    .service-card-item:hover {
        border-color: #3f6ad8;
        box-shadow: 0 6px 18px rgba(63, 106, 216, 0.08);
        transform: translateY(-2px);
    }

    /* Penyesuaian Otomatis Saat Tema Gelap (Dark Mode) Aktif */
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .bengkel-photo-thumb {
        border-color: #232832;
        background-color: #181c23;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .info-stat-tile {
        background-color: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.09);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .info-stat-tile:hover {
        background-color: rgba(255, 255, 255, 0.06);
        border-color: rgba(96, 165, 250, 0.45);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .info-tile-label {
        color: #94a3b8;
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .info-tile-value {
        color: #f1f5f9;
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .kuota-badge-pill {
        background-color: rgba(56, 189, 248, 0.16);
        color: #38bdf8;
        border-color: rgba(56, 189, 248, 0.35);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .kuota-progress-wrap {
        background-color: rgba(255, 255, 255, 0.12);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .btn-maps-adaptive {
        background-color: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.16);
        color: #e2e8f0;
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .btn-maps-adaptive:hover {
        background-color: rgba(59, 130, 246, 0.18);
        border-color: #60a5fa;
        color: #ffffff;
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .service-card-item {
        background-color: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.09);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .service-card-item:hover {
        background-color: rgba(255, 255, 255, 0.06);
        border-color: rgba(96, 165, 250, 0.45);
    }
    :is([data-bs-theme="dark"], [data-theme="dark"], .dark, .dark-mode, .dark-theme) .service-card-footer {
        border-top-color: rgba(255, 255, 255, 0.1) !important;
    }
</style>

<div class="bengkel-detail-wrapper">
    {{-- Header Halaman --}}
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-shopbag icon-gradient bg-mean-fruit"></i>
                </div>
                <div>
                    {{ $bengkel->nama }}
                    <div class="page-title-subheading">Informasi profil bengkel, jam operasional, lokasi, dan ketersediaan kuota harian.</div>
                </div>
            </div>
            <div class="page-title-actions">
                @if ($bengkel->user_id === auth()->id())
                    <a href="{{ route('bengkels.edit', $bengkel) }}" class="btn btn-warning me-1">
                        <i class="fa fa-edit me-1"></i> Edit Profil
                    </a>
                    <a href="{{ route('bengkels.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Daftar Bengkel Saya
                    </a>
                @else
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Kartu Profil Utama Bengkel --}}
    <div class="main-card mb-3 card overflow-hidden">
        {{-- Banner Sampul Atas --}}
        <div class="bengkel-cover-banner">
            <img src="{{ $bengkel->fotoUrl() }}" alt="{{ $bengkel->nama }}">
            <div class="bengkel-cover-shade"></div>
            <div class="position-absolute top-0 end-0 p-3">
                <span class="badge bg-dark bg-opacity-50 text-white px-3 py-2">
                    <i class="fa fa-shield-alt text-info me-1"></i> Mitra Resmi TechCare
                </span>
            </div>
        </div>

        <div class="card-body p-4">
            {{-- Bagian Foto Profil, Nama, Status & Tombol Aksi --}}
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3 mb-4">
                <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-end gap-3">
                    <div class="bengkel-photo-box" data-bs-toggle="modal" data-bs-target="#fotoBengkelModal" title="Klik untuk memperbesar foto">
                        <img src="{{ $bengkel->fotoUrl() }}" alt="{{ $bengkel->nama }}" class="bengkel-photo-thumb">
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h3 class="fw-bold mb-0">{{ $bengkel->nama }}</h3>
                            <span class="badge rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 {{ $bengkel->is_open ? 'bg-success' : 'bg-danger' }}">
                                <span class="pulse-indicator"></span>
                                {{ $bengkel->is_open ? 'Buka' : 'Tutup' }}
                            </span>
                        </div>
                        <p class="text-muted mb-0">
                            <i class="fa fa-map-marker-alt text-danger me-1"></i> {{ $bengkel->alamat }}
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if ($bengkel->link_maps)
                        <a href="{{ $bengkel->link_maps }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-maps-adaptive">
                            <i class="fa fa-map-marked-alt me-1"></i> Google Maps
                        </a>
                    @endif

                    @if ($bisaBooking)
                        <a href="{{ route('bookings.create', ['bengkel_id' => $bengkel->id]) }}" class="btn btn-primary">
                            <i class="fa fa-calendar-plus me-1"></i> Booking Servis di Bengkel Ini
                        </a>
                    @else
                        <button type="button" class="btn btn-secondary" disabled>
                            <i class="fa fa-ban me-1"></i>
                            {{ !$bengkel->is_open ? 'Bengkel Sedang Tutup' : 'Kuota Hari Ini Penuh' }}
                        </button>
                    @endif
                </div>
            </div>

            <hr class="my-3 opacity-25">

            {{-- 3 Kartu Ringkasan Operasional --}}
            <div class="row g-3 mt-1">
                <div class="col-sm-6 col-lg-4">
                    <div class="info-stat-tile d-flex align-items-start gap-3">
                        <div class="info-tile-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fa fa-clock"></i>
                        </div>
                        <div>
                            <small class="info-tile-label">Jam Operasional</small>
                            <span class="info-tile-value">
                                {{ substr($bengkel->jam_buka, 0, 5) }} - {{ substr($bengkel->jam_tutup, 0, 5) }} WIB
                            </span>
                            <small class="{{ $bengkel->is_open ? 'text-success' : 'text-danger' }}">
                                {{ $bengkel->is_open ? 'Menerima unit servis hari ini' : 'Tidak menerima drop-off saat ini' }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="info-stat-tile d-flex align-items-start gap-3">
                        <div class="info-tile-icon bg-success bg-opacity-10 text-success">
                            <i class="fab fa-whatsapp fs-5"></i>
                        </div>
                        <div>
                            <small class="info-tile-label">Telepon / WhatsApp</small>
                            <span class="info-tile-value">{{ $bengkel->telepon }}</span>
                            @if ($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="small text-success text-decoration-none fw-semibold">
                                    Hubungi via WhatsApp <i class="fa fa-external-link-alt ms-1" style="font-size: 0.7rem;"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-4">
                    <div class="info-stat-tile d-flex align-items-start gap-3">
                        <div class="info-tile-icon {{ $sisaKuota > 0 ? 'bg-info bg-opacity-10 text-info' : 'bg-danger bg-opacity-10 text-danger' }}">
                            <i class="fa fa-laptop-medical"></i>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="info-tile-label">Kuota Servis Hari Ini</small>
                                @if ($sisaKuota > 0)
                                    <span class="kuota-badge-pill">Sisa {{ $sisaKuota }} slot</span>
                                @else
                                    <span class="badge bg-danger">Penuh</span>
                                @endif
                            </div>
                            <span class="info-tile-value mt-1">
                                {{ $kuotaTerpakai }} terpakai dari {{ $bengkel->kuota_harian }} slot
                            </span>
                            <div class="progress kuota-progress-wrap mt-2">
                                <div class="progress-bar {{ $sisaKuota > 0 ? 'bg-success' : 'bg-danger' }}"
                                     style="width: {{ $persenKuota }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Slot Integrasi Modul 2 (Katalog Layanan - Christopher) --}}
    <div class="main-card mb-3 card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                <i class="fa fa-tools text-primary me-2"></i> Katalog Layanan Servis ({{ $layananList->count() }})
            </span>
            @if (auth()->user()->hasRole('admin') || $bengkel->user_id === auth()->id())
                <a href="{{ route('services.create.bengkel', $bengkel) }}" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus me-1"></i> Tambah Layanan
                </a>
            @endif
        </div>
        <div class="card-body">
            @if ($layananList->count() > 0)
                <div class="row g-3">
                    @foreach ($layananList as $service)
                        @php
                            $namaLayanan = data_get($service, 'nama_layanan') ?? data_get($service, 'nama') ?? data_get($service, 'name') ?? 'Layanan Servis';
                            $deskripsiLayanan = data_get($service, 'deskripsi') ?? data_get($service, 'description') ?? 'Pengecekan dan perbaikan laptop oleh teknisi berpengalaman.';
                            $hargaLayanan = data_get($service, 'harga') ?? data_get($service, 'price') ?? 0;
                            $estimasi = data_get($service, 'estimasi_waktu') ?? data_get($service, 'estimasi') ?? data_get($service, 'duration');
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="service-card-item d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <span class="fw-bold">{{ $namaLayanan }}</span>
                                        @if ($estimasi)
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">
                                                <i class="fa fa-hourglass-half me-1"></i> {{ $estimasi }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($deskripsiLayanan, 95) }}</p>
                                </div>
                                <div class="pt-2 border-top service-card-footer d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.72rem;">Estimasi Biaya</small>
                                        <span class="fw-bold text-primary">
                                            Rp {{ number_format((float) $hargaLayanan, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    @if ($bisaBooking)
                                        <a href="{{ route('bookings.create', ['bengkel_id' => $bengkel->id, 'service_id' => $service->id]) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Pilih <i class="fa fa-arrow-right ms-1"></i>
                                        </a>
                                    @endif
                                </div>
                                @if (auth()->user()->hasRole('admin') || $bengkel->user_id === auth()->id())
                                    <div class="d-flex justify-content-end gap-2 pt-2">
                                        <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-edit me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('services.destroy', $service) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fa fa-clipboard-list fa-2x mb-2 d-block opacity-50"></i>
                    Daftar layanan servis dan estimasi harga untuk <strong>{{ $bengkel->nama }}</strong> belum tersedia.
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Preview Foto Bengkel --}}
<div class="modal fade" id="fotoBengkelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content overflow-hidden">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">{{ $bengkel->nama }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-dark text-center">
                <img src="{{ $bengkel->fotoUrl() }}" alt="{{ $bengkel->nama }}" class="img-fluid" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>
@endsection