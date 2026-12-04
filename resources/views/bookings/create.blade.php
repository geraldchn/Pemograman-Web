@extends('layouts.app')

@section('title', 'Buat Booking Servis - Techcare')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon"><i class="pe-7s-plus icon-gradient bg-mean-fruit"></i></div>
            <div>
                Buat Booking Servis
                <div class="page-title-subheading">Pilih laptop terdaftar, bengkel, dan layanan servis.</div>
            </div>
        </div>
    </div>
</div>

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

@if ($laptops->isEmpty())
<div class="alert alert-warning">
    Anda belum memiliki data laptop terdaftar. Silakan tambahkan laptop terlebih dahulu di menu <strong>Laptops</strong> sebelum membuat booking.
</div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="laptop_id" class="form-label fw-semibold">Pilih Laptop Anda</label>
                    <select id="laptop_id" name="laptop_id" class="form-select" required>
                        <option value="" selected disabled>-- Pilih Laptop Terdaftar --</option>
                        @foreach ($laptops as $laptop)
                        <option value="{{ $laptop->id }}" @selected(old('laptop_id')==$laptop->id)>
                            {{ $laptop->brand }} {{ $laptop->model }} {{ $laptop->serial_number ? "({$laptop->serial_number})" : '' }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="bengkel_id" class="form-label fw-semibold">Pilih Bengkel</label>
                    <select id="bengkel_id" name="bengkel_id" class="form-select" required>
                        <option value="">-- Pilih Bengkel Tujuan --</option>
                        @foreach ($bengkels as $bengkel)
                        <option value="{{ $bengkel->id }}" @selected(old('bengkel_id', request('bengkel_id'))==$bengkel->id) @disabled(! $bengkel->is_open)>
                            {{ $bengkel->nama }} ({{ $bengkel->is_open ? 'Buka - Kuota ' . $bengkel->kuota_harian . '/hari' : 'Tutup' }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="service_id" class="form-label fw-semibold">Pilih Layanan Servis</label>
                    <select id="service_id" name="service_id" class="form-select" required>
                        <option value="" data-harga="0">-- Pilih Jenis Layanan --</option>
                        @foreach ($bengkels as $bengkel)
                        @foreach ($bengkel->services as $layanan)
                        <option value="{{ $layanan->id }}" data-bengkel="{{ $bengkel->id }}" data-harga="{{ $layanan->harga }}" @selected(old('service_id')==$layanan->id)>
                            {{ $layanan->nama_layanan }} - Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                        </option>
                        @endforeach
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="scheduled_at" class="form-label fw-semibold">Tanggal Servis</label>
                    <input type="date" id="scheduled_at" name="scheduled_at"
                        value="{{ old('scheduled_at', date('Y-m-d')) }}"
                        min="{{ date('Y-m-d') }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold d-block">Metode Servis</label>
                    <div class="pt-1">
                        @foreach (['walk-in' => 'Walk-in', 'on-site' => 'On-site', 'delivery' => 'Delivery'] as $val => $label)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="service_method"
                                id="metode_{{ $val }}" value="{{ $val }}"
                                @checked(old('service_method', 'walk-in' )===$val)>
                            <label class="form-check-label" for="metode_{{ $val }}">{{ $label }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <label for="issue" class="form-label fw-semibold">Keluhan / Detail Kerusakan</label>
                    <textarea id="issue" name="issue" rows="4" class="form-control" required
                        placeholder="Jelaskan kendala laptop Anda...">{{ old('issue') }}</textarea>
                </div>

                <div class="col-12">
                    <div class="p-3 rounded border bg-light-subtle d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Total Biaya Otomatis</span>
                        <span id="display_total_biaya" class="fs-5 fw-bold text-primary">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('bookings.index') }}" class="tc-btn tc-btn-outline">Batal</a>
                <button type="submit" class="tc-btn tc-btn-primary">
                    <i class="fa fa-save me-1"></i> Simpan Booking
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const bengkelSelect = document.getElementById('bengkel_id');
    const serviceSelect = document.getElementById('service_id');

    function updateTotalBiaya() {
        const selected = serviceSelect.options[serviceSelect.selectedIndex];
        const harga = parseFloat(selected?.getAttribute('data-harga')) || 0;
        document.getElementById('display_total_biaya').textContent = 'Rp ' + harga.toLocaleString('id-ID');
    }

    // Hanya tampilkan layanan milik bengkel yang dipilih
    function filterLayanan() {
        for (const option of serviceSelect.options) {
            if (!option.dataset.bengkel) continue;
            option.hidden = option.disabled = option.dataset.bengkel !== bengkelSelect.value;
        }
        if (serviceSelect.options[serviceSelect.selectedIndex]?.disabled) serviceSelect.value = '';
        updateTotalBiaya();
    }

    bengkelSelect.addEventListener('change', filterLayanan);
    serviceSelect.addEventListener('change', updateTotalBiaya);
    filterLayanan();
</script>
@endsection
