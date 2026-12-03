@extends('layouts.app')

@section('title', 'Dashboard - TechCare')

@section('content')
<style>
    .tc-card {
        background-color: #1e2229;
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 12px;
        color: #e2e8f0;
        padding: 1.25rem;
        transition: border-color 0.15s ease;
    }

    .tc-card:hover {
        border-color: rgba(59, 130, 246, 0.4);
    }

    .tc-kpi-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 106px;
    }

    .tc-kpi-blue {
        border-left: 4px solid #3b82f6;
    }

    .tc-kpi-amber {
        border-left: 4px solid #f59e0b;
    }

    .tc-kpi-green {
        border-left: 4px solid #10b981;
    }

    .tc-kpi-purple {
        border-left: 4px solid #8b5cf6;
    }

    .tc-kpi-label {
        color: #94a3b8;
        font-size: 0.82rem;
        font-weight: 600;
    }

    .tc-kpi-value {
        color: #ffffff;
        font-size: 1.65rem;
        font-weight: 700;
        line-height: 1.2;
        margin: 4px 0;
    }

    .tc-kpi-sub {
        font-size: 0.76rem;
        color: #94a3b8;
    }

    .tc-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        flex-shrink: 0;
    }

    .tc-hero {
        background: linear-gradient(135deg, #1e293b 0%, #172033 100%);
        border: 1px solid rgba(59, 130, 246, 0.25);
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.25rem;
    }

    .tc-badge {
        display: inline-block;
        padding: 0.28rem 0.6rem;
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: 6px;
        letter-spacing: 0.03em;
    }

    .tc-badge-success {
        background: rgba(16, 185, 129, 0.16);
        color: #34d399;
    }

    .tc-badge-warning {
        background: rgba(245, 158, 11, 0.16);
        color: #fbbf24;
    }

    .tc-badge-danger {
        background: rgba(239, 68, 68, 0.16);
        color: #f87171;
    }

    .tc-badge-info {
        background: rgba(59, 130, 246, 0.16);
        color: #60a5fa;
    }

    .tc-table th {
        color: #94a3b8;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-top: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    }

    .tc-table td {
        color: #e2e8f0;
        vertical-align: middle;
        border-top: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* Customer Step Tracker */
    .tc-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 1.25rem 0;
    }

    .tc-steps::before {
        content: '';
        position: absolute;
        top: 14px;
        left: 10%;
        right: 10%;
        height: 3px;
        background: #2d333f;
        z-index: 0;
    }

    .tc-step {
        position: relative;
        z-index: 1;
        text-align: center;
        width: 33.33%;
    }

    .tc-step-dot {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #2d333f;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .tc-step.active .tc-step-dot {
        background: #3b82f6;
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25);
    }

    .tc-step.done .tc-step-dot {
        background: #10b981;
        color: #ffffff;
    }
</style>

<div class="container-fluid py-2">

    {{-- ===================================================================== --}}
    {{-- 1. ADMIN DASHBOARD                                                    --}}
    {{-- ===================================================================== --}}
    @if($roleType === 'admin')
    <div class="tc-hero">
        <div class="d-flex align-items-center my-1">
            <div class="tc-icon-box mr-3 me-3" style="background: rgba(59, 130, 246, 0.18); color: #60a5fa; width: 50px; height: 50px; font-size: 1.65rem;">
                <i class="pe-7s-graph2"></i>
            </div>
            <div>
                <h4 class="mb-1 font-weight-bold text-white">Admin Control Center</h4>
                <p class="mb-0 text-muted small">Overview of TechCare revenue, workshop capacity, and system-wide bookings.</p>
            </div>
        </div>
        <div class="d-flex align-items-center my-1">
            @if(Route::has('bengkels.index'))
            <a href="{{ route('bengkels.index') }}" class="btn btn-primary px-3 py-2 font-weight-bold mr-2 me-2">
                Manage Workshops
            </a>
            @endif
            @if(Route::has('users.index'))
            <a href="{{ route('users.index') }}" class="btn btn-outline-light px-3 py-2">
                Manage Users
            </a>
            @endif
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="row mb-2">
        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-blue">
                <div>
                    <div class="tc-kpi-label">Total Bookings</div>
                    <div class="tc-kpi-value">{{ $totalBookings }}</div>
                    <div class="tc-kpi-sub">All recorded orders</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
                    <i class="pe-7s-date"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-amber">
                <div>
                    <div class="tc-kpi-label">Active Repairs</div>
                    <div class="tc-kpi-value">{{ $activeBookingsCount }}</div>
                    <div class="tc-kpi-sub text-warning">Pending &amp; in progress</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24;">
                    <i class="pe-7s-tools"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-green">
                <div>
                    <div class="tc-kpi-label">Completed</div>
                    <div class="tc-kpi-value">{{ $completedBookingsCount }}</div>
                    <div class="tc-kpi-sub text-success">Finished repairs</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">
                    <i class="pe-7s-check"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-purple">
                <div>
                    <div class="tc-kpi-label">Estimated Revenue</div>
                    <div class="tc-kpi-value" style="font-size: 1.45rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="tc-kpi-sub">Excludes cancelled</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(139, 92, 246, 0.15); color: #a78bfa;">
                    <i class="pe-7s-cash"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart & Workshop Quotas --}}
    <div class="row mb-2">
        <div class="col-12 col-lg-8 mb-3">
            <div class="tc-card">
                <div class="mb-3">
                    <h6 class="font-weight-bold text-white mb-0">Monthly Service Performance</h6>
                    <small class="text-muted">Completed, active, and cancelled bookings over the last 6 months</small>
                </div>
                <div style="height: 270px;">
                    <canvas id="techcareAdminChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4 mb-3">
            <div class="tc-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="font-weight-bold text-white mb-0">Workshop Daily Quota</h6>
                    @if(Route::has('bengkels.index'))
                    <a href="{{ route('bengkels.index') }}" class="small">Manage</a>
                    @endif
                </div>

                @forelse($bengkels as $bengkel)
                @php
                $remaining = method_exists($bengkel, 'sisaKuotaHariIni') ? $bengkel->sisaKuotaHariIni() : $bengkel->kuota_harian;
                $used = max(0, $bengkel->kuota_harian - $remaining);
                $percent = $bengkel->kuota_harian > 0 ? round(($used / $bengkel->kuota_harian) * 100) : 0;
                @endphp
                <div class="mb-3 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="font-weight-bold text-white">{{ $bengkel->nama }}</span>
                        <span class="tc-badge {{ $bengkel->is_open ? 'tc-badge-success' : 'tc-badge-danger' }}">
                            {{ $bengkel->is_open ? 'Open' : 'Closed' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Remaining: <strong class="text-white">{{ $remaining }}</strong> / {{ $bengkel->kuota_harian }}</span>
                        <span>{{ $percent }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; background-color: #2d333f;">
                        <div class="progress-bar bg-primary" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-muted small mb-0">No workshops registered.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- All Recent Bookings Table --}}
    <div class="tc-card mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="font-weight-bold text-white mb-0">All Recent Bookings</h6>
                <small class="text-muted">Latest customer service requests across all workshops</small>
            </div>
            @if(Route::has('bookings.index'))
            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary text-light">View All &rarr;</a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-borderless tc-table mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Customer</th>
                        <th>Device</th>
                        <th>Service &amp; Workshop</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-right text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                    @php
                    $statusRaw = strtolower($booking->status ?? 'pending');
                    $badgeClass = match(true) {
                    in_array($statusRaw, ['completed', 'selesai']) => 'tc-badge-success',
                    in_array($statusRaw, ['cancelled', 'dibatalkan']) => 'tc-badge-danger',
                    in_array($statusRaw, ['in_progress', 'diagnosing', 'proses', 'dikerjakan']) => 'tc-badge-info',
                    default => 'tc-badge-warning',
                    };
                    @endphp
                    <tr>
                        <td class="font-weight-bold text-info">{{ $booking->booking_code ?? 'BK-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $booking->user->name ?? $booking->laptop?->user?->name ?? 'Customer' }}</td>
                        <td>{{ $booking->laptop ? $booking->laptop->brand . ' ' . $booking->laptop->model : '-' }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $booking->service_name ?? '-' }}</div>
                            <small class="text-muted">{{ $booking->workshop_name ?? '-' }}</small>
                        </td>
                        <td>{{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : $booking->created_at->format('d M Y') }}</td>
                        <td><span class="tc-badge {{ $badgeClass }}">{{ strtoupper(str_replace('_', ' ', $booking->status ?? 'pending')) }}</span></td>
                        <td class="text-right text-end">
                            @if(Route::has('bookings.show'))
                            <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary">Details</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No bookings recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 2. TECHNICIAN / WORKSHOP ADMIN DASHBOARD                              --}}
    {{-- ===================================================================== --}}
    @elseif($roleType === 'technician')
    <div class="tc-hero">
        <div class="d-flex align-items-center my-1">
            <div class="tc-icon-box mr-3 me-3" style="background: rgba(245, 158, 11, 0.18); color: #fbbf24; width: 50px; height: 50px; font-size: 1.65rem;">
                <i class="pe-7s-tools"></i>
            </div>
            <div>
                <h4 class="mb-1 font-weight-bold text-white">Technician Workbench — {{ $user->name }}</h4>
                <p class="mb-0 text-muted small">Manage incoming repair tickets, update diagnostic logs, and monitor workshop slots.</p>
            </div>
        </div>
        <div class="d-flex align-items-center my-1">
            @if(Route::has('tracking.index'))
            <a href="{{ route('tracking.index') }}" class="btn btn-primary px-3 py-2 font-weight-bold mr-2 me-2">
                Update Service Tracking
            </a>
            @endif
            @if(Route::has('bengkels.index'))
            <a href="{{ route('bengkels.index') }}" class="btn btn-outline-light px-3 py-2">
                Workshop Status
            </a>
            @endif
        </div>
    </div>

    {{-- 4 Operational KPI Cards (No Financial Clutter) --}}
    <div class="row mb-2">
        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-amber">
                <div>
                    <div class="tc-kpi-label">Pending Intake</div>
                    <div class="tc-kpi-value">{{ $pendingBookingsCount }}</div>
                    <div class="tc-kpi-sub text-warning">Awaiting check-in</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24;">
                    <i class="pe-7s-clock"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-blue">
                <div>
                    <div class="tc-kpi-label">On Workbench</div>
                    <div class="tc-kpi-value">{{ $inProgressBookingsCount }}</div>
                    <div class="tc-kpi-sub text-info">Currently being repaired</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
                    <i class="pe-7s-tools"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-green">
                <div>
                    <div class="tc-kpi-label">Ready for Pickup</div>
                    <div class="tc-kpi-value">{{ $completedBookingsCount }}</div>
                    <div class="tc-kpi-sub text-success">Completed repairs</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">
                    <i class="pe-7s-check"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-purple">
                <div>
                    <div class="tc-kpi-label">Open Slots Today</div>
                    <div class="tc-kpi-value">{{ $totalAvailableSlots }}</div>
                    <div class="tc-kpi-sub">Remaining workshop capacity</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(139, 92, 246, 0.15); color: #a78bfa;">
                    <i class="pe-7s-home"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Repair Queue + Workshop Status --}}
    <div class="row mb-2">
        <div class="col-12 col-lg-8 mb-3">
            <div class="tc-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="font-weight-bold text-white mb-0">Active Repair Queue</h6>
                        <small class="text-muted">Prioritized devices waiting for diagnosis or repair completion</small>
                    </div>
                    @if(Route::has('bookings.index'))
                    <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary text-light">All Tickets &rarr;</a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless tc-table mb-0">
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Laptop &amp; Issue</th>
                                <th>Customer</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th class="text-right text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($workbenchQueue as $ticket)
                            @php
                            $st = strtolower($ticket->status ?? 'pending');
                            $stBadge = in_array($st, ['in_progress', 'diagnosing', 'proses', 'dikerjakan'])
                            ? 'tc-badge-info'
                            : 'tc-badge-warning';
                            @endphp
                            <tr>
                                <td class="font-weight-bold text-info">{{ $ticket->booking_code ?? 'BK-' . str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="font-weight-bold text-white">
                                        {{ $ticket->laptop ? $ticket->laptop->brand . ' ' . $ticket->laptop->model : 'Laptop Unit' }}
                                    </div>
                                    <small class="text-muted">{{ $ticket->service_name ?? 'General Checkup' }}</small>
                                </td>
                                <td>{{ $ticket->user->name ?? $ticket->laptop?->user?->name ?? 'Customer' }}</td>
                                <td>{{ $ticket->booking_date ? \Carbon\Carbon::parse($ticket->booking_date)->format('d M Y') : '-' }}</td>
                                <td><span class="tc-badge {{ $stBadge }}">{{ strtoupper(str_replace('_', ' ', $ticket->status ?? 'pending')) }}</span></td>
                                <td class="text-right text-end">
                                    @if(Route::has('tracking.index'))
                                    <a href="{{ route('tracking.index') }}" class="btn btn-sm btn-primary mr-1 me-1">Update</a>
                                    @endif
                                    @if(Route::has('bookings.show'))
                                    <a href="{{ route('bookings.show', $ticket->id) }}" class="btn btn-sm btn-outline-light">Detail</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No pending repairs in the queue. All caught up!
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4 mb-3">
            <div class="tc-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="font-weight-bold text-white mb-0">Workshop Capacity</h6>
                    @if(Route::has('bengkels.index'))
                    <a href="{{ route('bengkels.index') }}" class="small">Toggle Open/Close</a>
                    @endif
                </div>

                @forelse($bengkels as $bengkel)
                @php
                $remaining = method_exists($bengkel, 'sisaKuotaHariIni') ? $bengkel->sisaKuotaHariIni() : $bengkel->kuota_harian;
                $used = max(0, $bengkel->kuota_harian - $remaining);
                $percent = $bengkel->kuota_harian > 0 ? round(($used / $bengkel->kuota_harian) * 100) : 0;
                @endphp
                <div class="mb-3 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="font-weight-bold text-white">{{ $bengkel->nama }}</span>
                        <span class="tc-badge {{ $bengkel->is_open ? 'tc-badge-success' : 'tc-badge-danger' }}">
                            {{ $bengkel->is_open ? 'Open' : 'Closed' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Slots left: <strong class="text-white">{{ $remaining }}</strong> / {{ $bengkel->kuota_harian }}</span>
                        <span>{{ $percent }}% full</span>
                    </div>
                    <div class="progress" style="height: 6px; background-color: #2d333f;">
                        <div class="progress-bar bg-warning" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-muted small mb-0">No workshop assigned.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 3. CUSTOMER DASHBOARD                                                 --}}
    {{-- ===================================================================== --}}
    @else
    <div class="tc-hero">
        <div class="d-flex align-items-center my-1">
            <div class="tc-icon-box mr-3 me-3" style="background: rgba(59, 130, 246, 0.18); color: #60a5fa; width: 50px; height: 50px; font-size: 1.65rem;">
                <i class="pe-7s-monitor"></i>
            </div>
            <div>
                <h4 class="mb-1 font-weight-bold text-white">Welcome back, {{ $user->name }}</h4>
                <p class="mb-0 text-muted small">Track your laptop repair progress, schedule a new service, or manage your registered devices.</p>
            </div>
        </div>
        <div class="d-flex align-items-center my-1">
            @if(Route::has('bookings.create'))
            <a href="{{ route('bookings.create') }}" class="btn btn-primary px-3 py-2 font-weight-bold mr-2 me-2">
                + New Service Booking
            </a>
            @endif
            @if(Route::has('laptops.index'))
            <a href="{{ route('laptops.index') }}" class="btn btn-outline-light px-3 py-2">
                My Laptops
            </a>
            @endif
        </div>
    </div>

    {{-- 3 Personal KPI Cards --}}
    <div class="row mb-2">
        <div class="col-12 col-md-4 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-amber">
                <div>
                    <div class="tc-kpi-label">Active Repairs</div>
                    <div class="tc-kpi-value">{{ $activeBookingsCount }}</div>
                    <div class="tc-kpi-sub text-warning">Currently in workshop</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24;">
                    <i class="pe-7s-tools"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-green">
                <div>
                    <div class="tc-kpi-label">Completed Services</div>
                    <div class="tc-kpi-value">{{ $completedBookingsCount }}</div>
                    <div class="tc-kpi-sub text-success">Total finished repairs</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">
                    <i class="pe-7s-check"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 mb-3">
            <div class="tc-card tc-kpi-card tc-kpi-blue">
                <div>
                    <div class="tc-kpi-label">Registered Laptops</div>
                    <div class="tc-kpi-value">{{ $userLaptops->count() }}</div>
                    <div class="tc-kpi-sub">Saved in your account</div>
                </div>
                <div class="tc-icon-box" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
                    <i class="pe-7s-monitor"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Repair Step Tracker & My Laptops --}}
    <div class="row mb-2">
        <div class="col-12 col-lg-7 mb-3">
            <div class="tc-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="font-weight-bold text-white mb-0">Live Repair Status</h6>
                    @if(Route::has('tracking.index'))
                    <a href="{{ route('tracking.index') }}" class="small">Full Tracking &rarr;</a>
                    @endif
                </div>

                @if($activeService)
                @php
                $curStatus = strtolower($activeService->status ?? 'pending');
                $step = match(true) {
                in_array($curStatus, ['completed', 'selesai']) => 3,
                in_array($curStatus, ['in_progress', 'diagnosing', 'proses', 'dikerjakan']) => 2,
                default => 1,
                };
                @endphp
                <div class="p-3 rounded mt-2" style="background: #16191f; border: 1px solid rgba(59,130,246,0.25);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-info">
                            {{ $activeService->booking_code ?? 'BK-' . str_pad($activeService->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="tc-badge tc-badge-info">{{ strtoupper(str_replace('_', ' ', $activeService->status)) }}</span>
                    </div>

                    <h5 class="text-white font-weight-bold mb-1">
                        {{ $activeService->laptop ? $activeService->laptop->brand . ' ' . $activeService->laptop->model : 'My Laptop' }}
                    </h5>
                    <p class="small text-muted mb-3">
                        {{ $activeService->service_name ?? 'Laptop Repair' }} &bull; {{ $activeService->workshop_name ?? 'TechCare Workshop' }}
                    </p>

                    {{-- 3-Step Visual Progress --}}
                    <div class="tc-steps">
                        <div class="tc-step {{ $step >= 1 ? ($step > 1 ? 'done' : 'active') : '' }}">
                            <div class="tc-step-dot">1</div>
                            <div class="small text-white">Booked</div>
                        </div>
                        <div class="tc-step {{ $step >= 2 ? ($step > 2 ? 'done' : 'active') : '' }}">
                            <div class="tc-step-dot">2</div>
                            <div class="small text-white">In Repair</div>
                        </div>
                        <div class="tc-step {{ $step >= 3 ? 'done' : '' }}">
                            <div class="tc-step-dot">3</div>
                            <div class="small text-white">Ready</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        @if(Route::has('bookings.show'))
                        <a href="{{ route('bookings.show', $activeService->id) }}" class="btn btn-sm btn-outline-primary">
                            View Booking Details
                        </a>
                        @endif
                    </div>
                </div>
                @else
                <div class="p-4 rounded mt-2 text-center" style="background: #16191f;">
                    <p class="text-muted mb-3">You have no active laptop repairs at the moment.</p>
                    @if(Route::has('bookings.create'))
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm px-3">
                        + Book a Service Now
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-5 mb-3">
            <div class="tc-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="font-weight-bold text-white mb-0">My Registered Laptops</h6>
                    @if(Route::has('laptops.create'))
                    <a href="{{ route('laptops.create') }}" class="small">+ Add Laptop</a>
                    @endif
                </div>

                @forelse($userLaptops->take(4) as $laptop)
                <div class="d-flex align-items-center justify-content-between py-2" style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <div>
                        <div class="font-weight-bold text-white small">{{ $laptop->brand }} {{ $laptop->model }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">SN: {{ $laptop->serial_number ?? '-' }}</div>
                    </div>
                    @if(Route::has('bookings.create'))
                    <a href="{{ route('bookings.create') }}" class="btn btn-sm btn-outline-secondary text-light" style="font-size: 0.75rem;">
                        Book Service
                    </a>
                    @endif
                </div>
                @empty
                <p class="text-muted small mb-0">No laptops registered yet. Add your laptop to speed up service booking.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Customer Personal Booking History --}}
    <div class="tc-card mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="font-weight-bold text-white mb-0">My Service History</h6>
                <small class="text-muted">Your recent and past service bookings</small>
            </div>
            @if(Route::has('bookings.index'))
            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary text-light">All My Bookings &rarr;</a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-borderless tc-table mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Laptop</th>
                        <th>Service &amp; Workshop</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-right text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                    @php
                    $statusRaw = strtolower($booking->status ?? 'pending');
                    $badgeClass = match(true) {
                    in_array($statusRaw, ['completed', 'selesai']) => 'tc-badge-success',
                    in_array($statusRaw, ['cancelled', 'dibatalkan']) => 'tc-badge-danger',
                    in_array($statusRaw, ['in_progress', 'diagnosing', 'proses', 'dikerjakan']) => 'tc-badge-info',
                    default => 'tc-badge-warning',
                    };
                    @endphp
                    <tr>
                        <td class="font-weight-bold text-info">{{ $booking->booking_code ?? 'BK-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $booking->laptop ? $booking->laptop->brand . ' ' . $booking->laptop->model : '-' }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $booking->service_name ?? '-' }}</div>
                            <small class="text-muted">{{ $booking->workshop_name ?? '-' }}</small>
                        </td>
                        <td>{{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : $booking->created_at->format('d M Y') }}</td>
                        <td><span class="tc-badge {{ $badgeClass }}">{{ strtoupper(str_replace('_', ' ', $booking->status ?? 'pending')) }}</span></td>
                        <td class="text-right text-end">
                            @if(Route::has('bookings.show'))
                            <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary">Details</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">You haven't made any service bookings yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

@if($roleType === 'admin')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('techcareAdminChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                        label: 'Completed',
                        data: @json($chartCompleted),
                        backgroundColor: '#10b981',
                        borderRadius: 6
                    },
                    {
                        label: 'In Progress',
                        data: @json($chartInProgress),
                        backgroundColor: '#3b82f6',
                        borderRadius: 6
                    },
                    {
                        label: 'Cancelled',
                        data: @json($chartCancelled),
                        backgroundColor: '#ef4444',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#cbd5e1'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#94a3b8'
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.04)'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#94a3b8',
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.06)'
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endsection