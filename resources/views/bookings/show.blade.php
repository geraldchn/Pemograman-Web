@extends('layouts.app')

@section('title', 'Detail Booking - Techcare')

@section('content')
@php
$isManager = auth()->user()->hasRole('admin', 'admin_bengkel', 'teknisi');
$isOwner = ($booking->laptop?->user_id === auth()->id()) || ($booking->user_id === auth()->id());
$isCompleted = in_array(strtolower($booking->status), ['completed', 'selesai']);
$payment = $booking->pembayaran;
$review = $booking->penilaian;
@endphp

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon"><i class="pe-7s-info icon-gradient bg-mean-fruit"></i></div>
            <div>
                Detail Booking {{ $booking->code() }}
                <div class="page-title-subheading">Informasi lengkap jadwal, laptop, dan layanan servis Anda.</div>
            </div>
        </div>
        <div class="page-title-actions d-flex flex-wrap gap-2">
            {{-- Tombol Bayar --}}
            @if ($isCompleted && ! $payment && ! $isManager && $isOwner)
            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalBayar{{ $booking->id }}">
                <i class="fa fa-credit-card"></i> Bayar
            </button>
            @endif

            {{-- Tombol Beri Review --}}
            @if ($isCompleted && $payment && ! $review && ! $isManager && $isOwner)
            <button type="button" class="btn btn-sm btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalReview{{ $booking->id }}">
                <i class="fa fa-star"></i> Beri Review
            </button>
            @endif

            {{-- Tombol Edit & Hapus Ulasan Milik Sendiri --}}
            @if ($review && ! $isManager && $isOwner)
            <button type="button" class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalEditReview{{ $review->id }}">
                <i class="fa fa-pencil"></i> Edit Ulasan
            </button>

            <form action="{{ route('penilaian.destroy', $review) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Yakin ingin menghapus ulasan Anda untuk servis ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fa fa-trash"></i> Hapus Ulasan
                </button>
            </form>
            @endif

            {{-- Verifikasi Lunas untuk Admin / Admin Bengkel --}}
            @if ($isManager && $payment && $payment->status_pembayaran !== 'Lunas')
            <form action="{{ route('pembayaran.status', $payment) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_pembayaran" value="Lunas">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fa fa-check"></i> Verifikasi Lunas
                </button>
            </form>
            @endif

            <a href="{{ route('bookings.index') }}" class="tc-btn tc-btn-outline">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

@foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
@if (session($key))
<div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
    {{ session($key) }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@endforeach

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th style="width: 220px;">Kode Booking</th>
                <td class="fw-bold">{{ $booking->code() }}</td>
            </tr>
            <tr>
                <th>Laptop</th>
                <td>{{ $booking->laptop->brand }} {{ $booking->laptop->model }}</td>
            </tr>
            <tr>
                <th>Bengkel</th>
                <td>{{ $booking->workshop_name }}</td>
            </tr>
            <tr>
                <th>Layanan Servis</th>
                <td>{{ $booking->service_name }}</td>
            </tr>
            <tr>
                <th>Tanggal Servis</th>
                <td>{{ $booking->scheduled_at?->format('d F Y') ?? '-' }}</td>
            </tr>
            <tr>
                <th>Metode Servis</th>
                <td class="text-uppercase">{{ $booking->service_method }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td><span class="tc-badge tc-badge-accent">{{ ucfirst($booking->status) }}</span></td>
            </tr>
            <tr>
                <th>Total Biaya</th>
                <td class="fw-bold text-primary">Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Status Pembayaran</th>
                <td>
                    @if (! $isCompleted)
                    <span class="text-muted">Menunggu servis selesai</span>
                    @elseif (! $payment)
                    <span class="badge bg-secondary">Belum Dibayar</span>
                    @else
                    @php
                    $payBadge = match($payment->status_pembayaran) {
                    'Lunas' => 'bg-success',
                    'Menunggu Verifikasi' => 'bg-warning text-dark',
                    default => 'bg-secondary',
                    };
                    @endphp
                    <span class="badge {{ $payBadge }}">{{ $payment->status_pembayaran }}</span>
                    <span class="text-muted ms-1">({{ $payment->metode_pembayaran }})</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Keluhan</th>
                <td>{{ $booking->issue }}</td>
            </tr>
        </table>

        @if ($booking->status === 'received')
        <hr class="my-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <form action="{{ route('bookings.reschedule', $booking) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="scheduled_at" class="form-label fw-semibold">Ubah Tanggal Servis</label>
                        <input type="date" id="scheduled_at" name="scheduled_at"
                            value="{{ $booking->scheduled_at?->format('Y-m-d') }}"
                            min="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <button type="submit" class="tc-btn tc-btn-primary align-self-end">Ubah Jadwal</button>
                </form>
            </div>

            <div class="col-md-6 text-md-end">
                {{-- Form tanpa tombol: dikirim dari tombol "Ya, Batalkan & Hapus" di modal #cancelModal --}}
                <form id="cancel-form" action="{{ route('bookings.cancel', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                </form>

                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                    <i class="fa fa-times me-1"></i> Batalkan & Hapus Booking
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Kartu Ulasan Customer --}}
@if ($review)
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Ulasan Anda</span>
        <div class="text-warning">
            @for ($i = 1; $i <= 5; $i++)
                <i class="fa {{ $i <= $review->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                @endfor
                <span class="text-muted ms-1">({{ $review->rating }}/5)</span>
        </div>
    </div>
    <div class="card-body">
        <p class="mb-1">{{ $review->ulasan ?: 'Tidak ada komentar tambahan.' }}</p>
        <small class="text-muted">Terakhir diperbarui: {{ $review->updated_at?->format('d M Y, H:i') }}</small>
    </div>
</div>
@endif

{{-- Modal Konfirmasi Batalkan Booking --}}
@if ($booking->status === 'received')
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Batalkan Booking?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Booking <strong>{{ $booking->code() }}</strong> beserta data pembayaran dan
                penilaiannya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                <button type="submit" form="cancel-form" class="btn btn-danger">Ya, Batalkan & Hapus</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Modal Payment --}}
@if ($isCompleted && ! $payment && $isOwner)
<div class="modal fade" id="modalBayar{{ $booking->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('pembayaran.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="service_booking_id" value="{{ $booking->id }}">
            <div class="modal-header">
                <h5 class="modal-title">Pembayaran Servis {{ $booking->code() }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Bengkel &amp; Layanan</label>
                    <input type="text" class="form-control" value="{{ $booking->workshop_name }} - {{ $booking->service_name }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Total Tagihan</label>
                    <input type="text" class="form-control fw-bold" value="Rp {{ number_format($booking->total_cost, 0, ',', '.') }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select name="metode_pembayaran" class="form-select" required>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer Bank">Transfer Bank (BCA / Mandiri)</option>
                        <option value="E-Wallet">E-Wallet (GoPay / OVO / DANA / ShopeePay)</option>
                        <option value="Tunai">Tunai di Bengkel</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Modal Beri Review --}}
@if ($isCompleted && $payment && ! $review && $isOwner)
<div class="modal fade" id="modalReview{{ $booking->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('penilaian.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="service_booking_id" value="{{ $booking->id }}">
            <div class="modal-header">
                <h5 class="modal-title">Beri Review - {{ $booking->workshop_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Layanan Servis</label>
                    <input type="text" class="form-control" value="{{ $booking->code() }} - {{ $booking->service_name }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rating Layanan (1 - 5) <span class="text-danger">*</span></label>
                    <select name="rating" class="form-select" required>
                        <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                        <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                        <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                        <option value="2">⭐⭐ (2 - Kurang)</option>
                        <option value="1">⭐ (1 - Sangat Kecewa)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ulasan Pengalaman Servis</label>
                    <textarea name="ulasan" rows="3" class="form-control" placeholder="Ceritakan hasil perbaikan, kecepatan, dan pelayanan bengkel..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-warning text-dark fw-semibold">Kirim Review</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Modal Edit Ulasan --}}
@if ($review && $isOwner)
<div class="modal fade" id="modalEditReview{{ $review->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('penilaian.update', $review) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Ulasan - {{ $booking->workshop_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Layanan Servis</label>
                    <input type="text" class="form-control" value="{{ $booking->code() }} - {{ $booking->service_name }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rating Layanan (1 - 5) <span class="text-danger">*</span></label>
                    <select name="rating" class="form-select" required>
                        <option value="5" {{ (int) $review->rating === 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                        <option value="4" {{ (int) $review->rating === 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 - Puas)</option>
                        <option value="3" {{ (int) $review->rating === 3 ? 'selected' : '' }}>⭐⭐⭐ (3 - Cukup)</option>
                        <option value="2" {{ (int) $review->rating === 2 ? 'selected' : '' }}>⭐⭐ (2 - Kurang)</option>
                        <option value="1" {{ (int) $review->rating === 1 ? 'selected' : '' }}>⭐ (1 - Sangat Kecewa)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ulasan Pengalaman Servis</label>
                    <textarea name="ulasan" rows="3" class="form-control" placeholder="Perbarui ulasan Anda...">{{ old('ulasan', $review->ulasan) }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

<style>
    /* Hilangkan garis/bayangan terang di sekeliling area modal */
    .modal .modal-dialog {
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        outline: 0 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.modal').forEach(function(modalEl) {
            document.body.appendChild(modalEl);
        });
    });
</script>
@endsection