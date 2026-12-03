@extends('layouts.app')

@section('title', 'Detail Booking - Techcare')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon"><i class="pe-7s-info icon-gradient bg-mean-fruit"></i></div>
            <div>
                Detail Booking {{ $booking->code() }}
                <div class="page-title-subheading">Informasi lengkap jadwal, laptop, dan layanan servis Anda.</div>
            </div>
        </div>
        <div class="page-title-actions">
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
                <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-times me-1"></i> Batalkan Booking
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection