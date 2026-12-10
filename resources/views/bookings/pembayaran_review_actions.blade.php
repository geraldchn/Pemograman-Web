@php
    $isManager = auth()->user()->hasRole('admin', 'admin_bengkel', 'teknisi');
    $isOwner = ($booking->laptop?->user_id === auth()->id()) || ($booking->user_id === auth()->id());
    $isCompleted = in_array(strtolower($booking->status), ['completed', 'selesai']);
    $payment = $booking->pembayaran;
    $review = $booking->penilaian;
@endphp

{{-- Alur 1: Servis selesai & belum bayar -> Tombol Bayar --}}
@if ($isCompleted && ! $payment && ! $isManager && $isOwner)
    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalBayar{{ $booking->id }}">
        <i class="fa fa-credit-card"></i> Bayar
    </button>
@endif

{{-- Alur 2: Sudah bayar & belum review -> Tombol Beri Review --}}
@if ($isCompleted && $payment && ! $review && ! $isManager && $isOwner)
    <button type="button" class="btn btn-sm btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalReview{{ $booking->id }}">
        <i class="fa fa-star"></i> Beri Review
    </button>
@endif

{{-- Alur 3: Sudah memberi review milik sendiri -> Tombol Edit & Hapus Ulasan --}}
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