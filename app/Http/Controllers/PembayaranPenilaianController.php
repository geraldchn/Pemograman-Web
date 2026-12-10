<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penilaian;
use App\Models\ServiceBooking;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranPenilaianController extends Controller
{
    public function pembayaranIndex()
    {
        $pembayaranList = Pembayaran::with('serviceBooking')->latest()->get();

        $bookingList = ServiceBooking::with('laptop.owner')
            ->orderByDesc('id')
            ->get()
            ->map(function ($booking) {
                $booking->computed_price = (float) $booking->total_cost;
                return $booking;
            });

        return view('pembayaran.index', compact('pembayaranList', 'bookingList'));
    }

    public function storePembayaran(Request $request)
    {
        $validated = $request->validate([
            'service_booking_id' => 'required|integer|exists:service_bookings,id',
            'kode_referensi'     => 'nullable|string|max:50|unique:pembayaran,kode_referensi',
            'nama_pelanggan'     => 'nullable|string|max:120',
            'jumlah_tagihan'     => 'nullable|numeric|min:0',
            'metode_pembayaran'  => 'required|string|max:50',
        ]);

        $booking = ServiceBooking::with('laptop.owner')->findOrFail($validated['service_booking_id']);
        $tagihanFinal = (float) $booking->total_cost > 0
            ? (float) $booking->total_cost
            : (float) ($validated['jumlah_tagihan'] ?? 0);

        Pembayaran::create([
            'service_booking_id' => $validated['service_booking_id'],
            'kode_referensi'     => $validated['kode_referensi'] ?? ('PAY-' . strtoupper(uniqid())),
            'nama_pelanggan'     => $validated['nama_pelanggan'] ?? ($booking->laptop?->owner?->name ?? Auth::user()->name),
            'jumlah_tagihan'     => $tagihanFinal,
            'metode_pembayaran'  => $validated['metode_pembayaran'],
            'status_pembayaran'  => 'Menunggu Verifikasi',
        ]);

        return back()->with('success', 'Data pembayaran layanan servis berhasil dikirim.');
    }

    public function updateStatusPembayaran(Request $request, Pembayaran $pembayaran)
    {
        if (!in_array(auth()->user()->role ?? '', ['admin', 'admin_bengkel'])) {
            abort(403, 'Hanya Admin atau Admin Bengkel yang dapat mengubah status pembayaran.');
        }

        $validated = $request->validate([
            'status_pembayaran' => 'required|in:Belum Bayar,Menunggu Verifikasi,Lunas',
        ]);

        $pembayaran->update([
            'status_pembayaran' => $validated['status_pembayaran'],
            'dibayar_pada' => $validated['status_pembayaran'] === 'Lunas'
                ? ($pembayaran->dibayar_pada ?? now())
                : null,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function penilaianIndex()
    {
        $penilaianList = Penilaian::with(['servis', 'serviceBooking'])->latest()->get();

        $assessedBookingIds = Penilaian::whereNotNull('service_booking_id')
            ->pluck('service_booking_id')
            ->toArray();

        $completedBookings = ServiceBooking::with('laptop.owner')
            ->whereIn('status', ['completed', 'selesai'])
            ->whereNotIn('id', $assessedBookingIds)
            ->orderByDesc('id')
            ->get();

        return view('penilaian.index', compact('penilaianList', 'completedBookings'));
    }

    public function storePenilaian(Request $request)
    {
        $validated = $request->validate([
            'service_booking_id' => 'required|integer|exists:service_bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
        ]);

        $booking = ServiceBooking::with('laptop.owner')->findOrFail($validated['service_booking_id']);

        $isOwner = $booking->laptop?->user_id === Auth::id() || $booking->user_id === Auth::id();
        if (! $isOwner && ! Auth::user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki akses untuk memberi ulasan pada pesanan ini.');
        }

        if (!in_array(strtolower($booking->status), ['completed', 'selesai'])) {
            return back()->with('error', 'Penilaian hanya dapat diberikan untuk layanan servis yang sudah selesai.');
        }

        if (Penilaian::where('service_booking_id', $booking->id)->exists()) {
            return back()->with('error', 'Pesanan servis ini sudah memiliki penilaian.');
        }

        $kodeServis = $booking->code();
        $servis = Servis::firstOrCreate(
            ['kode_servis' => $kodeServis],
            [
                'nama_pelanggan' => $booking->laptop?->owner?->name ?? 'Pelanggan',
                'jenis_layanan' => $booking->service_name ?? 'Servis Laptop',
                'keluhan' => $booking->issue ?? '-',
                'status' => 'selesai',
            ]
        );

        Penilaian::create([
            'service_booking_id' => $booking->id,
            'servis_id' => $servis->id,
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return back()->with('success', 'Penilaian layanan servis berhasil dikirim.');
    }

    public function updatePenilaian(Request $request, Penilaian $penilaian)
    {
        $penilaian->loadMissing('serviceBooking.laptop');
        $booking = $penilaian->serviceBooking;

        $isOwner = $booking && ($booking->laptop?->user_id === Auth::id() || $booking->user_id === Auth::id());
        if (! $isOwner && ! Auth::user()->hasRole('admin')) {
            abort(403, 'Anda hanya dapat mengubah ulasan milik Anda sendiri.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
        ]);

        $penilaian->update([
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return back()->with('success', 'Ulasan penilaian berhasil diperbarui.');
    }

    public function destroyPenilaian(Penilaian $penilaian)
    {
        $penilaian->loadMissing('serviceBooking.laptop');
        $booking = $penilaian->serviceBooking;

        $isOwner = $booking && ($booking->laptop?->user_id === Auth::id() || $booking->user_id === Auth::id());
        if (! $isOwner && ! Auth::user()->hasRole('admin')) {
            abort(403, 'Anda hanya dapat menghapus ulasan milik Anda sendiri.');
        }

        $penilaian->delete();

        return back()->with('success', 'Ulasan penilaian berhasil dihapus.');
    }
}