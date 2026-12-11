@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-3 gap-2">
        <div>
            <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                &larr; Kembali ke Katalog Bengkel
            </a>
            <div class="d-flex align-items-center gap-2">
                <h2 class="mb-1">Layanan — {{ $bengkel->nama }}</h2>
                @if($bengkel->is_open)
                <span class="badge bg-success">BUKA</span>
                @else
                <span class="badge bg-secondary">TUTUP</span>
                @endif
            </div>
            <p class="text-muted mb-0">
                {{ $bengkel->alamat ?? 'Alamat belum diisi' }}
                @if ($bengkel->jam_buka)
                &bull; Jam Buka: {{ $bengkel->jam_buka }}
                @endif
                &bull; Kuota Harian: {{ $bengkel->kuota_harian }}
            </p>
        </div>
    </div>

    @foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $key => $type)
    @if (session($key))
    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
        {{ session($key) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @endforeach

    <form method="GET" action="{{ route('services.show', $bengkel) }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama layanan...">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <option value="software" @selected(strtolower((string) request('kategori'))==='software' )>Software</option>
                <option value="hardware" @selected(strtolower((string) request('kategori'))==='hardware' )>Hardware</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request('search') || request('kategori'))
            <a href="{{ route('services.show', $bengkel) }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Estimasi Waktu</th>
                            <th>Harga</th>
                            <th width="16%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $index => $service)
                        @php
                        $kategori = strtolower(trim($service->kategori ?? ''));
                        [$badgeClass, $badgeStyle] = match ($kategori) {
                        'software' => ['text-white', 'background-color: #0d6efd !important; color: #ffffff !important;'],
                        'hardware' => ['text-dark', 'background-color: #ffc107 !important; color: #000000 !important;'],
                        default => ['text-white', 'background-color: #6c757d !important; color: #ffffff !important;'],
                        };
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $service->nama_layanan }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }}" style="{{ $badgeStyle }}">
                                    {{ $service->kategori }}
                                </span>
                            </td>
                            <td>{{ $service->estimasi_waktu }} Jam</td>
                            <td>Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($bengkel->is_open)
                                <a href="{{ route('bookings.create', ['bengkel_id' => $bengkel->id, 'service_id' => $service->id]) }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="fa fa-calendar-plus-o"></i> Booking
                                </a>
                                @else
                                <button type="button" class="btn btn-secondary btn-sm" disabled>
                                    Bengkel Tutup
                                </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada layanan untuk bengkel ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bagian Rating & Ulasan Pelanggan --}}
    @php
        $listPenilaian = $penilaians ?? collect();
        $totalUlasan = $listPenilaian->count();
        $rataRata = $totalUlasan > 0 ? round($listPenilaian->avg('rating'), 1) : 0;
    @endphp

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
            <h5 class="mb-0 fw-semibold">
                <i class="fa fa-star text-warning me-1"></i> Ulasan & Rating Pelanggan
            </h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark fs-6">
                    <i class="fa fa-star"></i> {{ number_format($rataRata, 1) }} / 5.0
                </span>
                <span class="text-muted small">({{ $totalUlasan }} ulasan)</span>
            </div>
        </div>

        <div class="card-body">
            @forelse ($listPenilaian as $item)
                @php
                    $namaCustomer = $item->serviceBooking?->user?->name
                        ?? $item->servis?->nama_pelanggan
                        ?? 'Customer';
                    $namaLayanan = $item->serviceBooking?->service_name
                        ?? $item->servis?->jenis_layanan
                        ?? null;
                    $rating = (int) ($item->rating ?? 0);
                @endphp

                <div class="{{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="fw-bold">
                                <i class="fa fa-user-circle text-secondary me-1"></i> {{ $namaCustomer }}
                                @if ($namaLayanan)
                                    <span class="badge bg-light text-dark border fw-normal ms-1">{{ $namaLayanan }}</span>
                                @endif
                            </div>
                            <div class="mt-1" aria-label="Rating {{ $rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $rating)
                                        <i class="fa fa-star text-warning"></i>
                                    @else
                                        <i class="fa fa-star-o text-muted"></i>
                                    @endif
                                @endfor
                                <span class="text-muted small ms-1">({{ $rating }}/5)</span>
                            </div>
                        </div>

                        <small class="text-muted">
                            <i class="fa fa-clock-o me-1"></i>
                            {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                        </small>
                    </div>

                    <p class="mb-0 mt-2 text-body">
                        {{ $item->ulasan ?: 'Tidak ada komentar ulasan.' }}
                    </p>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    Belum ada ulasan untuk bengkel ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection