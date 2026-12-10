@extends('layouts.app')

@section('title', 'Buat Booking Servis - TechCare')

@section('content')
<div class="container-fluid py-2">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            {{-- Header & Navigasi Kembali ke Halaman Bengkel --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="font-weight-bold mb-1">Form Booking Servis</h4>
                    <p class="text-muted small mb-0">Lengkapi detail perangkat dan jadwal servis untuk bengkel pilihan Anda.</p>
                </div>
                <a href="{{ route('services.show', $selectedBengkel->id) }}" class="btn btn-outline-secondary btn-sm">
                    &larr; Kembali ke Bengkel
                </a>
            </div>

            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Peringatan jika Customer belum punya laptop terdaftar (Step 1 Flow) --}}
            @if($laptops->isEmpty())
            <div class="card mb-3 border-warning">
                <div class="card-body text-center py-4">
                    <i class="pe-7s-monitor text-warning" style="font-size: 2.5rem;"></i>
                    <h5 class="font-weight-bold mt-2">Belum Ada Laptop Terdaftar</h5>
                    <p class="text-muted small mb-3">
                        Sesuai alur layanan TechCare, Anda wajib mendaftarkan laptop terlebih dahulu di menu <strong>Laptops</strong> sebelum membuat booking.
                    </p>
                    @if(Route::has('laptops.create'))
                    <a href="{{ route('laptops.create') }}" class="btn btn-primary">
                        + Daftarkan Laptop Sekarang
                    </a>
                    @elseif(Route::has('laptops.index'))
                    <a href="{{ route('laptops.index') }}" class="btn btn-primary">
                        Buka Menu Laptops
                    </a>
                    @endif
                </div>
            </div>
            @else
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    {{-- Info Bengkel Terpilih (Terkunci dari Service Catalog) --}}
                    <div class="p-3 rounded mb-4" style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25);">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-primary mb-1">Bengkel Pilihan</span>
                                <h5 class="font-weight-bold mb-1">{{ $selectedBengkel->nama }}</h5>
                                <div class="small text-muted">
                                    {{ $selectedBengkel->alamat ?? 'Batam' }} &bull; Kuota Harian: <strong>{{ $selectedBengkel->kuota_harian }}</strong> unit/hari
                                </div>
                            </div>
                            <a href="{{ route('services.index') }}" class="small">Ganti Bengkel</a>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="bengkel_id" value="{{ $selectedBengkel->id }}">

                        {{-- 1. Pilih Laptop --}}
                        <div class="form-group mb-3">
                            <label for="laptop_id" class="font-weight-bold">Pilih Laptop Anda <span class="text-danger">*</span></label>
                            <select name="laptop_id" id="laptop_id" class="form-control" required>
                                <option value="">-- Pilih Perangkat Laptop --</option>
                                @foreach($laptops as $laptop)
                                <option value="{{ $laptop->id }}" {{ old('laptop_id') == $laptop->id ? 'selected' : '' }}>
                                    {{ $laptop->brand }} {{ $laptop->model }} {{ $laptop->serial_number ? '(SN: ' . $laptop->serial_number . ')' : '' }}
                                </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">
                                Laptop belum ada di daftar? <a href="{{ route('laptops.index') }}">Tambah di menu Laptops</a>.
                            </small>
                        </div>

                        {{-- 2. Pilih Layanan dari Bengkel Ini --}}
                        <div class="form-group mb-3">
                            <label for="service_id" class="font-weight-bold">Jenis Layanan Servis <span class="text-danger">*</span></label>
                            <select name="service_id" id="service_id" class="form-control" required>
                                <option value="">-- Pilih Layanan --</option>
                                @foreach($selectedBengkel->services as $srv)
                                @php
                                $isSelected = old('service_id', $selectedService?->id) == $srv->id;
                                @endphp
                                <option value="{{ $srv->id }}" data-harga="{{ $srv->harga }}" {{ $isSelected ? 'selected' : '' }}>
                                    {{ $srv->nama_layanan }} — Rp {{ number_format($srv->harga, 0, ',', '.') }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- 3. Tanggal Booking & Metode Servis --}}
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label for="scheduled_at" class="font-weight-bold">Tanggal Booking <span class="text-danger">*</span></label>
                                <input type="date"
                                    name="scheduled_at"
                                    id="scheduled_at"
                                    class="form-control"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('scheduled_at', date('Y-m-d')) }}"
                                    required>
                            </div>

                            <div class="col-md-6 form-group mb-3">
                                <label for="service_method" class="font-weight-bold">Metode Servis <span class="text-danger">*</span></label>
                                <select name="service_method" id="service_method" class="form-control" required>
                                    <option value="walk-in" {{ old('service_method') === 'walk-in' ? 'selected' : '' }}>Walk-in (Antar Langsung ke Bengkel)</option>
                                    <option value="on-site" {{ old('service_method') === 'on-site' ? 'selected' : '' }}>On-site (Teknisi ke Lokasi)</option>
                                    <option value="delivery" {{ old('service_method') === 'delivery' ? 'selected' : '' }}>Delivery (Antar-Jemput Kurir)</option>
                                </select>
                            </div>
                        </div>

                        {{-- 4. Keluhan Kerusakan --}}
                        <div class="form-group mb-4">
                            <label for="issue" class="font-weight-bold">Keluhan / Detail Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="issue"
                                id="issue"
                                rows="3"
                                class="form-control"
                                placeholder="Contoh: Laptop cepat panas dan mati mendadak saat membuka aplikasi berat..."
                                required>{{ old('issue') }}</textarea>
                        </div>

                        {{-- Estimasi Biaya & Tombol Submit --}}
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <small class="text-muted d-block">Estimasi Biaya Layanan</small>
                                <h5 class="font-weight-bold text-primary mb-0" id="estimasi-harga">
                                    Rp {{ number_format($selectedService?->harga ?? 0, 0, ',', '.') }}
                                </h5>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold">
                                Konfirmasi Booking Servis
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectService = document.getElementById('service_id');
        const hargaText = document.getElementById('estimasi-harga');
        if (!selectService || !hargaText) return;

        function updateHarga() {
            const opt = selectService.options[selectService.selectedIndex];
            const harga = opt ? Number(opt.getAttribute('data-harga') || 0) : 0;
            hargaText.textContent = 'Rp ' + harga.toLocaleString('id-ID');
        }

        selectService.addEventListener('change', updateHarga);
        updateHarga();
    });
</script>
@endsection