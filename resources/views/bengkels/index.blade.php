@extends('layouts.app')

@section('title', 'Kelola Profil Bengkel - Techcare')

@section('content')
<style>
    .bengkel-actions {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: nowrap;
    }

    .bengkel-actions form {
        margin: 0;
        padding: 0;
        display: inline-flex;
    }

    .bengkel-action-btn {
        width: 34px;
        height: 34px;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        border-radius: 8px !important;
        border-width: 1px;
        border-style: solid;
        text-decoration: none;
        transition: all 0.15s ease-in-out;
        cursor: pointer;
        line-height: 1;
    }

    .bengkel-action-btn svg {
        width: 16px;
        height: 16px;
        display: block;
        flex-shrink: 0;
        fill: none;
        stroke: currentColor;
    }

    .bengkel-action-view {
        color: #38bdf8 !important;
        background-color: rgba(56, 189, 248, 0.14) !important;
        border-color: rgba(56, 189, 248, 0.45) !important;
    }
    .bengkel-action-view:hover {
        color: #0f172a !important;
        background-color: #38bdf8 !important;
        border-color: #38bdf8 !important;
    }

    .bengkel-action-edit {
        color: #fbbf24 !important;
        background-color: rgba(251, 191, 36, 0.14) !important;
        border-color: rgba(251, 191, 36, 0.45) !important;
    }
    .bengkel-action-edit:hover {
        color: #0f172a !important;
        background-color: #fbbf24 !important;
        border-color: #fbbf24 !important;
    }

    .bengkel-action-delete {
        color: #f87171 !important;
        background-color: rgba(248, 113, 113, 0.14) !important;
        border-color: rgba(248, 113, 113, 0.45) !important;
    }
    .bengkel-action-delete:hover {
        color: #0f172a !important;
        background-color: #f87171 !important;
        border-color: #f87171 !important;
    }

    .bengkel-action-locked {
        color: #94a3b8 !important;
        background-color: rgba(148, 163, 184, 0.12) !important;
        border-color: rgba(148, 163, 184, 0.35) !important;
        cursor: not-allowed;
        opacity: 0.85 !important;
    }
</style>

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-home icon-gradient bg-mean-fruit"></i>
            </div>
            <div>
                Kelola Profil Bengkel
                <div class="page-title-subheading">Daftar bengkel yang Anda kelola, atur status buka/tutup, dan kuota harian.</div>
            </div>
        </div>
        <div class="page-title-actions">
            <a href="{{ route('bengkels.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i> Daftarkan Bengkel Baru
            </a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa fa-exclamation-triangle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="main-card mb-3 card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Daftar Bengkel Milik Anda ({{ $bengkels->count() }})</span>
        <form method="GET" action="{{ route('bengkels.index') }}" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama bengkel...">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="buka" {{ request('status') === 'buka' ? 'selected' : '' }}>Buka</option>
                <option value="tutup" {{ request('status') === 'tutup' ? 'selected' : '' }}>Tutup</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="align-middle mb-0 table table-borderless table-striped table-hover">
            <thead>
                <tr>
                    <th class="ps-4">Bengkel</th>
                    <th>Kontak & Lokasi</th>
                    <th class="text-center">Jam Operasional</th>
                    <th class="text-center">Kuota Harian</th>
                    <th class="text-center">Status Buka/Tutup</th>
                    <th class="text-center pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bengkels as $bengkel)
                    @php
                        $punyaBooking = $bengkel->hasBookings();
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $bengkel->fotoUrl() }}" alt="{{ $bengkel->nama }}"
                                     class="rounded" width="56" height="44" style="object-fit: cover;">
                                <div>
                                    <div class="fw-bold">{{ $bengkel->nama }}</div>
                                    <small class="text-muted">{{ Str::limit($bengkel->alamat, 45) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div><i class="fa fa-phone text-muted me-1"></i> {{ $bengkel->telepon }}</div>
                            @if ($bengkel->link_maps)
                                <a href="{{ $bengkel->link_maps }}" target="_blank" class="small text-decoration-none">
                                    <i class="fa fa-map-marker-alt text-danger me-1"></i> Lihat Google Maps
                                </a>
                            @else
                                <span class="small text-muted">Link Maps belum diisi</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">
                                {{ substr($bengkel->jam_buka, 0, 5) }} - {{ substr($bengkel->jam_tutup, 0, 5) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold">{{ $bengkel->sisaKuotaHariIni() }}</span> / {{ $bengkel->kuota_harian }} slot
                        </td>
                        <td class="text-center">
                            <form action="{{ route('bengkels.toggle-status', $bengkel) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="btn btn-sm d-inline-flex align-items-center justify-content-center gap-1 {{ $bengkel->is_open ? 'btn-success' : 'btn-secondary' }}"
                                        title="Klik untuk mengubah status buka/tutup">
                                    @if ($bengkel->is_open)
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M9 12l2 2 4-4"/>
                                        </svg>
                                        <span>Buka</span>
                                    @else
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <line x1="15" y1="9" x2="9" y2="15"/>
                                            <line x1="9" y1="9" x2="15" y2="15"/>
                                        </svg>
                                        <span>Tutup</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="text-center pe-4 text-nowrap">
                            <div class="bengkel-actions">
                                <a href="{{ route('bengkels.show', $bengkel) }}"
                                   class="bengkel-action-btn bengkel-action-view"
                                   title="Lihat Tampilan Customer" aria-label="Lihat Tampilan Customer">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </a>
                                <a href="{{ route('bengkels.edit', $bengkel) }}"
                                   class="bengkel-action-btn bengkel-action-edit"
                                   title="Edit Profil" aria-label="Edit Profil">
                                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                                @if ($punyaBooking)
                                    <button type="button"
                                            class="bengkel-action-btn bengkel-action-locked"
                                            disabled
                                            title="Tidak dapat dihapus karena sudah memiliki booking"
                                            aria-label="Tidak dapat dihapus karena sudah memiliki booking">
                                        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </button>
                                @else
                                    <form action="{{ route('bengkels.destroy', $bengkel) }}" method="POST"
                                          data-nama="{{ $bengkel->nama }}"
                                          onsubmit="return confirm('Yakin ingin menghapus bengkel ' + this.dataset.nama + '?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bengkel-action-btn bengkel-action-delete"
                                                title="Hapus Bengkel" aria-label="Hapus Bengkel">
                                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                <line x1="10" y1="11" x2="10" y2="17"/>
                                                <line x1="14" y1="11" x2="14" y2="17"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa fa-store-slash fa-2x mb-2 d-block"></i>
                            Belum ada bengkel terdaftar. Klik <strong>Daftarkan Bengkel Baru</strong> untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection