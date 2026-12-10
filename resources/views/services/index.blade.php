@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-4 gap-2">
        <div>
            <h2 class="mb-1">Katalog Bengkel</h2>
            <p class="text-muted mb-0">Pilih salah satu bengkel untuk melihat daftar layanan yang tersedia.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="GET" action="{{ route('services.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau alamat bengkel...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if (request('search'))
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="row g-3 align-items-start">
        @forelse ($bengkels as $bengkel)
            @php
                $reviews = $bengkel->reviews ?? collect();
                $reviewsCount = $bengkel->reviews_count ?? $reviews->count();
                $avgRating = $bengkel->avg_rating ?? $reviews->avg(fn ($r) => $r->rating ?? $r->nilai ?? $r->skor ?? 0);
                $latestReview = $reviews->first();
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-auto shadow-sm border rounded-3" style="min-height: unset;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h6 class="card-title fw-bold mb-0">{{ strtoupper($bengkel->nama) }}</h6>
                            <span class="badge {{ $bengkel->is_open ? 'bg-success' : 'bg-secondary' }}">
                                {{ $bengkel->is_open ? 'BUKA' : 'TUTUP' }}
                            </span>
                        </div>

                        <p class="text-muted small mb-2">{{ $bengkel->alamat ?? 'Alamat belum diisi' }}</p>

                        <div class="small mb-2">
                            <div><strong>Jam Buka:</strong> {{ $bengkel->jam_buka ?? '-' }}</div>
                            <div><strong>Kuota Harian:</strong> {{ $bengkel->kuota_harian }}</div>
                            <div><strong>Jumlah Layanan:</strong> {{ $bengkel->services_count }} layanan</div>
                        </div>

                        {{-- Ringkasan Review Bengkel --}}
                        <div class="border-top pt-2 mb-3">
                            @if ($reviewsCount > 0)
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-warning text-dark">
                                        ★ {{ number_format((float) $avgRating, 1) }}
                                    </span>
                                    <span class="text-muted small">{{ $reviewsCount }} ulasan</span>
                                </div>

                                @if ($latestReview)
                                    @php
                                        $reviewerName = $latestReview->serviceBooking?->user?->name
                                            ?? $latestReview->servis?->nama_pelanggan
                                            ?? 'Pelanggan';
                                        $reviewText = $latestReview->ulasan
                                            ?? $latestReview->komentar
                                            ?? $latestReview->catatan
                                            ?? $latestReview->deskripsi
                                            ?? '-';
                                    @endphp
                                    <p class="text-muted small mb-0">
                                        "{{ $reviewText }}" — <strong>{{ $reviewerName }}</strong>
                                    </p>
                                @endif
                            @else
                                <span class="text-muted small">Belum ada ulasan</span>
                            @endif
                        </div>

                        <a href="{{ route('services.show', $bengkel) }}" class="btn btn-sm btn-primary w-100">
                            Lihat Layanan Bengkel
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card h-auto shadow-sm" style="min-height: unset;">
                    <div class="card-body text-center py-4 text-muted">
                        Belum ada data bengkel yang cocok.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection