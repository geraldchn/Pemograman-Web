@extends('layouts.app')

@section('title', 'Riwayat Booking - Techcare')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon"><i class="pe-7s-date icon-gradient bg-mean-fruit"></i></div>
            <div>
                Riwayat Booking Servis
                <div class="page-title-subheading">Daftar pemesanan servis laptop Anda dari database.</div>
            </div>
        </div>
        <div class="page-title-actions">
            <a href="{{ route('bookings.create') }}" class="tc-btn tc-btn-accent">
                <i class="fa fa-plus"></i> Buat Booking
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
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Laptop</th>
                        <th>Bengkel</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Total Biaya</th>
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
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $booking->code() }}</td>
                        <td>{{ $booking->laptop->brand }} {{ $booking->laptop->model }}</td>
                        <td>{{ $booking->workshop_name }}</td>
                        <td>{{ $booking->service_name }}</td>
                        <td>{{ $booking->scheduled_at?->format('d M Y') ?? '-' }}</td>
                        <td class="text-uppercase">{{ $booking->service_method }}</td>
                        <td><span class="{{ $badgeClass }}">{{ ucfirst($booking->status) }}</span></td>
                        <td class="fw-semibold">Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data booking di database. Klik <strong>Buat Booking</strong> untuk memulai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection