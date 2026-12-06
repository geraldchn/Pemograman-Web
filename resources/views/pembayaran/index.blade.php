@extends('layouts.app')

@section('content')
@php
    $isAdmin = in_array(auth()->user()->role ?? '', ['admin', 'admin_bengkel']);
@endphp

<div class="container py-4">
    <h3 class="mb-4">Pengelolaan Pembayaran Layanan Servis</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header fw-bold">Input Pembayaran Servis</div>
        <div class="card-body">
            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="booking-select" class="form-label">Booking Servis</label>
                        <select name="service_booking_id" id="booking-select" class="form-select" required>
                            <option value="">-- Pilih Booking Servis --</option>
                            @foreach ($bookingList as $booking)
                                @php
                                    $ownerName = $booking->laptop?->owner?->name ?? '';
                                    $hargaTagihan = $booking->computed_price ?? $booking->total_cost ?? 0;
                                @endphp
                                <option value="{{ $booking->id }}"
                                        data-pelanggan="{{ $ownerName }}"
                                        data-tagihan="{{ $hargaTagihan }}"
                                        {{ old('service_booking_id') == $booking->id ? 'selected' : '' }}>
                                    {{ $booking->code() }} - {{ $booking->service_name }} ({{ \Illuminate\Support\Str::limit($booking->issue, 30) }}) - Rp {{ number_format($hargaTagihan, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="kode_referensi" class="form-label">Kode Referensi</label>
                        <input type="text" id="kode_referensi" name="kode_referensi" class="form-control"
                               value="{{ old('kode_referensi', 'PAY-' . str_pad(($pembayaranList->count() + 1), 3, '0', STR_PAD_LEFT)) }}"
                               placeholder="Contoh: PAY-001" required>
                    </div>

                    <div class="col-md-6">
                        <label for="nama-pelanggan-input" class="form-label">Nama Pelanggan</label>
                        <input type="text" id="nama-pelanggan-input" name="nama_pelanggan" class="form-control"
                               value="{{ old('nama_pelanggan') }}"
                               placeholder="Otomatis terisi saat memilih booking" required>
                    </div>

                    <div class="col-md-3">
                        <label for="jumlah-tagihan-input" class="form-label">Jumlah Tagihan (Rp)</label>
                        <input type="number" step="0.01" min="0" id="jumlah-tagihan-input" name="jumlah_tagihan"
                               class="form-control bg-light"
                               value="{{ old('jumlah_tagihan') }}"
                               placeholder="Otomatis sesuai paket" readonly required>
                    </div>

                    <div class="col-md-3">
                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                        <select id="metode_pembayaran" name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Daftar Pembayaran Servis</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Booking</th>
                        <th>Pelanggan</th>
                        <th>Tagihan</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaranList as $item)
                        <tr>
                            <td>{{ $item->kode_referensi }}</td>
                            <td>{{ $item->serviceBooking?->code() ?? '#' . $item->service_booking_id }}</td>
                            <td>{{ $item->nama_pelanggan }}</td>
                            <td>Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
                            <td>{{ $item->metode_pembayaran }}</td>
                            <td>{{ $item->status_pembayaran }}</td>
                            <td>
                                @if ($isAdmin)
                                    <form action="{{ route('pembayaran.status', $item->id) }}" method="POST" class="d-flex gap-2 mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status_pembayaran" class="form-select form-select-sm">
                                            @foreach (['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'] as $status)
                                                <option value="{{ $status }}" @selected($item->status_pembayaran === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-warning"
                                                onclick="document.getElementById('edit-bayar-{{ $item->id }}').classList.toggle('d-none')">Edit</button>
                                        <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                @elseif ($item->status_pembayaran === 'Belum Bayar')
                                    <form action="{{ route('pembayaran.konfirmasi', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-primary">Saya sudah bayar</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @if ($isAdmin)
                            <tr id="edit-bayar-{{ $item->id }}" class="d-none">
                                <td colspan="7">
                                    <form action="{{ route('pembayaran.update', $item->id) }}" method="POST" class="row g-2 align-items-end">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-3">
                                            <label class="form-label">Kode Referensi</label>
                                            <input type="text" name="kode_referensi" value="{{ $item->kode_referensi }}" class="form-control" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Nama Pelanggan</label>
                                            <input type="text" name="nama_pelanggan" value="{{ $item->nama_pelanggan }}" class="form-control" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Tagihan (Rp)</label>
                                            <input type="number" step="0.01" min="0" name="jumlah_tagihan" value="{{ $item->jumlah_tagihan }}" class="form-control" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Metode</label>
                                            <select name="metode_pembayaran" class="form-select">
                                                @foreach (['Tunai', 'Transfer', 'E-Wallet'] as $metode)
                                                    <option value="{{ $metode }}" @selected($item->metode_pembayaran === $metode)>{{ $metode }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookingSelect = document.getElementById('booking-select');
    const pelangganInput = document.getElementById('nama-pelanggan-input');
    const tagihanInput = document.getElementById('jumlah-tagihan-input');

    function syncBookingDetails() {
        if (!bookingSelect) return;
        const selected = bookingSelect.options[bookingSelect.selectedIndex];
        if (!selected || !selected.value) {
            pelangganInput.value = '';
            tagihanInput.value = '';
            return;
        }

        const pelanggan = selected.getAttribute('data-pelanggan') || '';
        const tagihan = selected.getAttribute('data-tagihan') || '';

        if (pelanggan) pelangganInput.value = pelanggan;
        tagihanInput.value = tagihan;
    }

    bookingSelect?.addEventListener('change', syncBookingDetails);
    if (bookingSelect?.value) syncBookingDetails();
});
</script>
@endsection