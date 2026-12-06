@extends('layouts.app')

@section('content')
@php
    if (!isset($completedBookings)) {
        $assessedBookingIds = \App\Models\Penilaian::whereNotNull('service_booking_id')
            ->pluck('service_booking_id')
            ->toArray();

        $completedBookings = \App\Models\ServiceBooking::with('laptop.owner')
            ->whereIn('status', ['completed', 'selesai'])
            ->whereNotIn('id', $assessedBookingIds)
            ->orderByDesc('id')
            ->get();
    }
@endphp

<div class="container py-4">
    <h3 class="mb-4">Penilaian & Ulasan Layanan Servis</h3>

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
        <div class="card-header fw-bold">Beri Penilaian Layanan Servis</div>
        <div class="card-body">
            <form action="{{ route('penilaian.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="service_booking_id" class="form-label">Pilih Layanan Servis (Status Selesai)</label>
                        <select name="service_booking_id" id="service_booking_id" class="form-select" required>
                            <option value="">-- Pilih Layanan Servis yang Sudah Selesai --</option>
                            @foreach ($completedBookings as $booking)
                                <option value="{{ $booking->id }}" {{ old('service_booking_id') == $booking->id ? 'selected' : '' }}>
                                    {{ $booking->code() }} - {{ $booking->service_name }} ({{ \Illuminate\Support\Str::limit($booking->issue, 35) }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Setiap pesanan servis yang statusnya sudah <strong>completed</strong> dan belum dinilai akan otomatis muncul di sini.</div>
                    </div>

                    <div class="col-md-4">
                        <label for="rating" class="form-label">Rating Kepuasan (1 - 5)</label>
                        <select name="rating" id="rating" class="form-select" required>
                            <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                            <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4 - Puas)</option>
                            <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ (3 - Cukup)</option>
                            <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>⭐⭐ (2 - Kurang)</option>
                            <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>⭐ (1 - Sangat Kurang)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="ulasan" class="form-label">Ulasan / Komentar Layanan</label>
                        <textarea name="ulasan" id="ulasan" rows="3" class="form-control"
                                  placeholder="Tuliskan pengalaman Anda terkait kecepatan, keramahan, dan hasil perbaikan...">{{ old('ulasan') }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Kirim Penilaian</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Daftar Ulasan & Penilaian Pelanggan</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Servis</th>
                        <th>Kode Booking</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Tanggal</th>
                        <th style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penilaianList as $item)
                        <tr>
                            <td>{{ $item->servis?->kode_servis ?? 'SRV-' . $item->servis_id }}</td>
                            <td>{{ $item->serviceBooking?->code() ?? ($item->service_booking_id ? '#' . $item->service_booking_id : '-') }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ str_repeat('★', $item->rating) }}{{ str_repeat('☆', 5 - $item->rating) }} ({{ $item->rating }}/5)
                                </span>
                            </td>
                            <td>{{ $item->ulasan ?: '-' }}</td>
                            <td>{{ $item->created_at?->format('d M Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editPenilaianModal{{ $item->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('penilaian.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus ulasan penilaian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>

                                <!-- Modal Edit Penilaian -->
                                <div class="modal fade" id="editPenilaianModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('penilaian.update', $item->id) }}" method="POST" class="modal-content">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Penilaian</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Rating</label>
                                                    <select name="rating" class="form-select" required>
                                                        @for ($i = 5; $i >= 1; $i--)
                                                            <option value="{{ $i }}" {{ $item->rating == $i ? 'selected' : '' }}>
                                                                {{ $i }} Bintang
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Ulasan</label>
                                                    <textarea name="ulasan" rows="3" class="form-control">{{ $item->ulasan }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada ulasan penilaian layanan servis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection