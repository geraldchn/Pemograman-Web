<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\Laptop;
use App\Models\ServiceBooking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Tentukan tipe dashboard berdasarkan role user
        if ($user->hasRole('admin')) {
            $roleType = 'admin';
        } elseif ($user->hasRole('admin_bengkel', 'technician')) {
            $roleType = 'technician';
        } else {
            $roleType = 'customer';
        }

        $hasUserId = Schema::hasColumn('service_bookings', 'user_id');
        $relations = ($hasUserId && method_exists(ServiceBooking::class, 'user'))
            ? ['user', 'laptop']
            : ['laptop.user'];

        // Query dasar (Customer hanya melihat data miliknya sendiri)
        $bookingQuery = ServiceBooking::query();
        if ($roleType === 'customer') {
            if ($hasUserId) {
                $bookingQuery->where('user_id', $user->id);
            } else {
                $bookingQuery->whereHas('laptop', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            }
        }

        // Statistik Status Booking
        $totalBookings = (clone $bookingQuery)->count();

        $pendingBookingsCount = (clone $bookingQuery)
            ->whereIn('status', ['pending', 'menunggu', 'confirmed', 'dikonfirmasi'])
            ->count();

        $inProgressBookingsCount = (clone $bookingQuery)
            ->whereIn('status', ['in_progress', 'diagnosing', 'proses', 'dikerjakan'])
            ->count();

        $activeBookingsCount = (clone $bookingQuery)
            ->whereNotIn('status', ['completed', 'selesai', 'cancelled', 'dibatalkan'])
            ->count();

        $completedBookingsCount = (clone $bookingQuery)
            ->whereIn('status', ['completed', 'selesai'])
            ->count();

        // Estimasi pendapatan (khusus Admin)
        $costColumn = Schema::hasColumn('service_bookings', 'estimated_cost')
            ? 'estimated_cost'
            : (Schema::hasColumn('service_bookings', 'total_cost') ? 'total_cost' : null);

        $totalRevenue = ($roleType === 'admin' && $costColumn)
            ? (clone $bookingQuery)->whereNotIn('status', ['cancelled', 'dibatalkan'])->sum($costColumn)
            : 0;

        // Data Bengkel & Sisa Slot Hari Ini (untuk Admin & Technician)
        $bengkels = in_array($roleType, ['admin', 'technician']) && class_exists(Bengkel::class) && Schema::hasTable('bengkels')
            ? Bengkel::all()
            : collect();

        $totalAvailableSlots = $bengkels->sum(function ($bengkel) {
            if (! $bengkel->is_open) {
                return 0;
            }
            return method_exists($bengkel, 'sisaKuotaHariIni')
                ? $bengkel->sisaKuotaHariIni()
                : ($bengkel->kuota_harian ?? 0);
        });

        // Data Grafik 6 Bulan Terakhir (khusus Admin)
        $chartLabels = [];
        $chartCompleted = [];
        $chartInProgress = [];
        $chartCancelled = [];

        if ($roleType === 'admin') {
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $chartLabels[] = $month->format('M Y');

                $monthlyBase = ServiceBooking::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month);

                $chartCompleted[] = (clone $monthlyBase)
                    ->whereIn('status', ['completed', 'selesai'])
                    ->count();

                $chartInProgress[] = (clone $monthlyBase)
                    ->whereNotIn('status', ['completed', 'selesai', 'cancelled', 'dibatalkan'])
                    ->count();

                $chartCancelled[] = (clone $monthlyBase)
                    ->whereIn('status', ['cancelled', 'dibatalkan'])
                    ->count();
            }
        }

        // Antrean Kerja Aktif (khusus Technician)
        $workbenchQueue = $roleType === 'technician'
            ? (clone $bookingQuery)
            ->with($relations)
            ->whereNotIn('status', ['completed', 'selesai', 'cancelled', 'dibatalkan'])
            ->orderBy('scheduled_at', 'asc')
            ->take(8)
            ->get()
            : collect();

        // Data Perangkat & Servis Aktif (khusus Customer)
        $userLaptops = $roleType === 'customer' && class_exists(Laptop::class) && Schema::hasTable('laptops')
            ? Laptop::where('user_id', $user->id)->get()
            : collect();

        $activeService = $roleType === 'customer'
            ? (clone $bookingQuery)
            ->with(['laptop'])
            ->whereNotIn('status', ['completed', 'selesai', 'cancelled', 'dibatalkan'])
            ->latest()
            ->first()
            : null;

        // Riwayat / Daftar Booking Terbaru
        $recentBookings = (clone $bookingQuery)
            ->with($relations)
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'user',
            'roleType',
            'totalBookings',
            'pendingBookingsCount',
            'inProgressBookingsCount',
            'activeBookingsCount',
            'completedBookingsCount',
            'totalRevenue',
            'bengkels',
            'totalAvailableSlots',
            'chartLabels',
            'chartCompleted',
            'chartInProgress',
            'chartCancelled',
            'workbenchQueue',
            'userLaptops',
            'activeService',
            'recentBookings'
        ));
    }
}
