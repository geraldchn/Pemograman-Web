@extends('layouts.app')

@section('title', 'Service - Techcare')

@section('content')
@php
$isManager = auth()->user()->hasRole('admin', 'admin_bengkel', 'teknisi');
@endphp

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon"><i class="pe-7s-date icon-gradient bg-mean-fruit"></i></div>
            <div>
                Daftar Layanan Servis (Service)
                <div class="page-title-subheading">Pantau status servis, lakukan pembayaran setelah selesai, dan berikan review.</div>
            </div>
        </div>
        @if (! $isManager)
        <div class="page-title-actions">
            <a href="{{ route('services.index') }}" class="tc-btn tc-btn-accent">
                <i class="fa fa-plus"></i> Buat Booking
            </a>
        </div>
        @endif
    </div>
</div>

@foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $key => $type)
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
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Laptop</th>
                        <th>Bengkel &amp; Layanan</th>
                        <th>Tanggal</th>
                        <th>Status Servis</th>
                        <th>Total Biaya</th>
                        <th>Pembayaran &amp; Review</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                    @php
                    $badgeClass = match($booking->status) {
                        'received' => 'tc-badge tc-badge-accent',
                        'diagnosing' => 'badge bg-info text-dark',
                        'repairing' => 'badge bg-warning text-dark',
                        'completed' => 'tc-badge tc-badge-success',
                        'cancelled' => 'badge bg-danger',
                        default => 'badge bg-secondary',
                    };
                    $isCompleted = in_array(strtolower($booking->status), ['completed', 'selesai']);
                    $isOwner = ($booking->laptop?->user_id === auth()->id()) || ($booking->user_id === auth()->id());
                    $payment = $booking->pembayaran;
                    $review = $booking->penilaian;
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $booking->code() }}</td>
                        <td>
                            <div>{{ $booking->laptop->brand }} {{ $booking->laptop->model }}</div>
                            @if ($isManager)
                            <small class="text-muted">{{ $booking->laptop->owner->name ?? '-' }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $booking->workshop_name }}</div>
                            <small class="text-muted">{{ $booking->service_name }} ({{ strtoupper($booking->service_method) }})</small>
                        </td>
                        <td>{{ $booking->scheduled_at?->format('d M Y') ?? '-' }}</td>
                        <td><span class="{{ $badgeClass }}">{{ ucfirst($booking->status) }}</span></td>
                        <td class="fw-semibold">Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</td>
                        <td>
                            @if (! $isCompleted)
                            <span class="text-muted small">Menunggu servis selesai</span>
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
                            <div>
                                <span class="badge {{ $payBadge }}">{{ $payment->status_pembayaran }}</span>
                                <small class="text-muted d-block">{{ $payment->metode_pembayaran }}</small>
                            </div>
                            @if ($review)
                            <div class="mt-1 text-warning small">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fa {{ $i <= $review->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                                @endfor
                                <span class="text-muted">({{ $review->rating }}/5)</span>
                            </div>
                            @endif
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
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

                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data servis. Pilih bengkel di <strong>Service Catalog</strong> untuk memulai booking.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Payment, Beri Review, & Edit Ulasan --}}
@foreach ($bookings as $booking)
@php
$isCompleted = in_array(strtolower($booking->status), ['completed', 'selesai']);
$isOwner = ($booking->laptop?->user_id === auth()->id()) || ($booking->user_id === auth()->id());
$review = $booking->penilaian;
@endphp

@if ($isCompleted && ! $booking->pembayaran && $isOwner)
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

@if ($isCompleted && $booking->pembayaran && ! $review && $isOwner)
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
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.modal').forEach(function(modalEl) {
            document.body.appendChild(modalEl);
        });
    });
</script>
@endsection