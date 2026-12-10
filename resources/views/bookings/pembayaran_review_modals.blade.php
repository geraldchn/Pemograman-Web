@php
    $isOwner = ($booking->laptop?->user_id === auth()->id()) || ($booking->user_id === auth()->id());
    $isCompleted = in_array(strtolower($booking->status), ['completed', 'selesai']);
    $payment = $booking->pembayaran;
    $review = $booking->penilaian;
@endphp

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