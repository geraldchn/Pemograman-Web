<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Models\ServiceBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceBookingController extends Controller
{
    // Daftar bengkel & layanan sementara (nanti diganti query Model Bengkel & Layanan setelah Modul 1 & 2 merge)
    private function getMasterData(): array
    {
        return [
            'bengkels' => [
                ['nama' => 'Batam Laptop Center', 'is_open' => true, 'kuota_harian' => 5],
                ['nama' => 'Nagoya Tech Repair', 'is_open' => true, 'kuota_harian' => 3],
                ['nama' => 'Klinik Laptop Kepri (Tutup Sementara)', 'is_open' => false, 'kuota_harian' => 4],
            ],
            'layanans' => [
                ['nama' => 'Ganti Thermal Paste & Deep Cleaning', 'harga' => 150000],
                ['nama' => 'Install Ulang Windows 11 + Office', 'harga' => 120000],
                ['nama' => 'Upgrade RAM DDR4 8GB', 'harga' => 450000],
                ['nama' => 'Ganti LCD Laptop 14 Inch', 'harga' => 950000],
            ],
        ];
    }

    public function index()
    {
        $bookings = ServiceBooking::with('laptop')
            ->whereHas('laptop', fn($q) => $q->where('user_id', Auth::id()))
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $laptops = Laptop::where('user_id', Auth::id())->get();
        $master = $this->getMasterData();

        return view('bookings.create', [
            'laptops'  => $laptops,
            'bengkels' => $master['bengkels'],
            'layanans' => $master['layanans'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'laptop_id'      => 'required|exists:laptops,id',
            'workshop_name'  => 'required|string',
            'service_name'   => 'required|string',
            'scheduled_at'   => 'required|date|after_or_equal:today',
            'service_method' => 'required|in:walk-in,on-site,delivery',
            'issue'          => 'required|string|min:5',
        ]);

        // Pastikan laptop yang dipilih benar-benar milik user yang sedang login
        $laptop = Laptop::where('id', $validated['laptop_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $master = $this->getMasterData();
        $bengkel = collect($master['bengkels'])->firstWhere('nama', $validated['workshop_name']);
        $layanan = collect($master['layanans'])->firstWhere('nama', $validated['service_name']);

        if (!$bengkel || !$layanan) {
            return back()->withInput()->with('error', 'Pilihan bengkel atau layanan tidak valid.');
        }

        // 1. Validasi: Tolak jika bengkel tutup
        if (!$bengkel['is_open']) {
            return back()->withInput()->with('error', 'Booking ditolak: Bengkel yang dipilih sedang tutup.');
        }

        // 2. Validasi: Cek kuota harian bengkel pada tanggal tersebut di database
        $jumlahBookingHariIni = ServiceBooking::where('workshop_name', $bengkel['nama'])
            ->whereDate('scheduled_at', $validated['scheduled_at'])
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($jumlahBookingHariIni >= $bengkel['kuota_harian']) {
            return back()->withInput()->with('error', 'Booking ditolak: Kuota harian bengkel pada tanggal tersebut sudah penuh.');
        }

        // 3. Simpan ke database dengan perhitungan total biaya otomatis
        ServiceBooking::create([
            'user_id'        => Auth::id(),
            'laptop_id'      => $laptop->id,
            'workshop_name'  => $bengkel['nama'],
            'service_name'   => $layanan['nama'],
            'service_method' => $validated['service_method'],
            'issue'          => $validated['issue'],
            'scheduled_at'   => $validated['scheduled_at'],
            'total_cost'     => $layanan['harga'],
            'status'         => 'received',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking servis berhasil dibuat!');
    }

    public function show(ServiceBooking $booking)
    {
        abort_if($booking->laptop->user_id !== Auth::id(), 403);
        $booking->load('laptop');

        return view('bookings.show', compact('booking'));
    }

    public function reschedule(Request $request, ServiceBooking $booking)
    {
        abort_if($booking->laptop->user_id !== Auth::id(), 403);

        if ($booking->status !== 'received') {
            return back()->with('error', 'Jadwal hanya dapat diubah selama status masih Received.');
        }

        $validated = $request->validate([
            'scheduled_at' => 'required|date|after_or_equal:today',
        ]);

        $master = $this->getMasterData();
        $bengkel = collect($master['bengkels'])->firstWhere('nama', $booking->workshop_name);
        $kuotaMax = $bengkel['kuota_harian'] ?? 5;

        $jumlahBookingBaru = ServiceBooking::where('workshop_name', $booking->workshop_name)
            ->whereDate('scheduled_at', $validated['scheduled_at'])
            ->where('id', '!=', $booking->id)
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($jumlahBookingBaru >= $kuotaMax) {
            return back()->with('error', 'Gagal ubah jadwal: Kuota bengkel pada tanggal baru sudah penuh.');
        }

        $booking->update(['scheduled_at' => $validated['scheduled_at']]);

        return back()->with('success', 'Jadwal booking berhasil diperbarui.');
    }

    public function cancel(ServiceBooking $booking)
    {
        abort_if($booking->laptop->user_id !== Auth::id(), 403);

        if ($booking->status !== 'received') {
            return back()->with('error', 'Booking hanya dapat dibatalkan sebelum status Repairing.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }
}
