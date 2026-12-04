@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 mb-3 gap-2">
        <div>
            <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                &larr; Kembali ke Katalog Bengkel
            </a>
            <h2 class="mb-1">Layanan — {{ $bengkel->nama }}</h2>
            <p class="text-muted mb-0">
                {{ $bengkel->alamat ?? 'Alamat belum diisi' }}
                @if ($bengkel->jam_buka)
                    &bull; Jam Buka: {{ $bengkel->jam_buka }}
                @endif
            </p>
        </div>
    </div>

    @if (auth()->user()->hasRole('admin', 'admin_bengkel'))
        <a href="{{ route('services.create.bengkel', $bengkel) }}" class="btn btn-primary mb-3">Tambah Layanan</a>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="GET" action="{{ route('services.show', $bengkel) }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama layanan...">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <option value="software" @selected(strtolower((string) request('kategori')) === 'software')>Software</option>
                <option value="hardware" @selected(strtolower((string) request('kategori')) === 'hardware')>Hardware</option>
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $index => $service)
                            @php
                                $kategori = strtolower(trim($service->kategori ?? ''));
                                [$badgeClass, $badgeStyle] = match ($kategori) {
                                    'software' => ['text-white', 'background-color: #0d6efd !important; color: #ffffff !important;'],
                                    'hardware' => ['text-dark',  'background-color: #ffc107 !important; color: #000000 !important;'],
                                    default    => ['text-white', 'background-color: #6c757d !important; color: #ffffff !important;'],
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
</div>
@endsection