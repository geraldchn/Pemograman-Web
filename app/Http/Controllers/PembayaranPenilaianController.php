<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penilaian;
use App\Models\ServiceBooking;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranPenilaianController extends Controller
{
    /** Admin dan admin bengkel mengelola semua data; user lain hanya data booking miliknya. */
    private function isManager(): bool
    {
        return in_array(auth()->user()->role ?? '', ['admin', 'admin_bengkel'], true);
    }

    private function bookingsUntukUser()
    {
        $user = auth()->user();

        return ServiceBooking::query()
            ->when(! $this->isManager(), fn ($q) => $q->whereHas('laptop', fn ($l) => $l->where('user_id', $user->id)));
    }

    private function pastikanBookingMilik(int|string $bookingId): void
    {
        abort_unless($this->bookingsUntukUser()->whereKey($bookingId)->exists(), 403);
    }

    public function pembayaranIndex()
    {
        $bookings = $this->bookingsUntukUser();

        // Tagihan booking yang batal disembunyikan, kecuali sudah Lunas (riwayat uang masuk).
        $pembayaranList = Pembayaran::with('serviceBooking')
            ->whereIn('service_booking_id', (clone $bookings)->select('id'))
            ->where(fn ($q) => $q->where('status_pembayaran', 'Lunas')
                ->orWhereIn('service_booking_id', ServiceBooking::where('status', '!=', 'cancelled')->select('id')))
            ->latest()
            ->get();

        $bookingList = $bookings->with('laptop.owner')
            ->where('status', '!=', 'cancelled')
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
            'service_booking_id' => ['required', 'integer', Rule::exists('service_bookings', 'id')->whereNot('status', 'cancelled')],
            'kode_referensi' => 'required|string|max:50|unique:pembayaran,kode_referensi',
            'nama_pelanggan' => 'required|string|max:120',
            'jumlah_tagihan' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $this->pastikanBookingMilik($validated['service_booking_id']);

        $booking = ServiceBooking::findOrFail($validated['service_booking_id']);
        $tagihanFinal = (float) $booking->total_cost > 0
            ? (float) $booking->total_cost
            : (float) $validated['jumlah_tagihan'];

        Pembayaran::create([
            'service_booking_id' => $validated['service_booking_id'],
            'kode_referensi' => $validated['kode_referensi'],
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'jumlah_tagihan' => $tagihanFinal,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => 'Belum Bayar',
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran layanan servis berhasil disimpan.');
    }

    public function updatePembayaran(Request $request, Pembayaran $pembayaran)
    {
        abort_unless($this->isManager(), 403, 'Hanya Admin atau Admin Bengkel yang dapat mengubah data pembayaran.');

        $validated = $request->validate([
            'kode_referensi' => 'required|string|max:50|unique:pembayaran,kode_referensi,'.$pembayaran->id,
            'nama_pelanggan' => 'required|string|max:120',
            'jumlah_tagihan' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $pembayaran->update($validated);

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroyPembayaran(Pembayaran $pembayaran)
    {
        abort_unless($this->isManager(), 403, 'Hanya Admin atau Admin Bengkel yang dapat menghapus data pembayaran.');

        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }

    /** Pelanggan menandai tagihannya sudah dibayar; admin yang memverifikasi jadi Lunas. */
    public function konfirmasiPembayaran(Pembayaran $pembayaran)
    {
        $this->pastikanBookingMilik($pembayaran->service_booking_id);

        if ($pembayaran->status_pembayaran !== 'Belum Bayar') {
            return back()->withErrors(['status' => 'Tagihan ini sudah dikonfirmasi.']);
        }

        $pembayaran->update(['status_pembayaran' => 'Menunggu Verifikasi']);

        return redirect()->route('pembayaran.index')->with('success', 'Konfirmasi terkirim, menunggu verifikasi admin.');
    }

    public function updateStatusPembayaran(Request $request, Pembayaran $pembayaran)
    {
        if (! $this->isManager()) {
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

        return redirect()->route('pembayaran.index')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function penilaianIndex()
    {
        $user = auth()->user();
        $bookingIds = $this->bookingsUntukUser()->select('id');

        $penilaianList = Penilaian::with(['servis', 'serviceBooking'])
            ->when(! $this->isManager(), fn ($q) => $q->where(fn ($w) => $w
                ->whereIn('service_booking_id', $bookingIds)
                ->orWhereIn('servis_id', Servis::untuk($user)->select('id'))))
            ->latest()
            ->get();

        $assessedBookingIds = Penilaian::whereNotNull('service_booking_id')
            ->pluck('service_booking_id')
            ->toArray();

        $completedBookings = $this->bookingsUntukUser()->with('laptop.owner')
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

        $this->pastikanBookingMilik($validated['service_booking_id']);

        $booking = ServiceBooking::with('laptop.owner')->findOrFail($validated['service_booking_id']);

        if (! in_array(strtolower($booking->status), ['completed', 'selesai'])) {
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

        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian layanan servis berhasil dikirim.');
    }

    public function updatePenilaian(Request $request, Penilaian $penilaian)
    {
        $this->pastikanPenilaianMilik($penilaian);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
        ]);

        $penilaian->update([
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return redirect()->route('penilaian.index')
            ->with('success', 'Ulasan penilaian berhasil diperbarui.');
    }

    public function destroyPenilaian(Penilaian $penilaian)
    {
        $this->pastikanPenilaianMilik($penilaian);

        $penilaian->delete();

        return redirect()->route('penilaian.index')
            ->with('success', 'Ulasan penilaian berhasil dihapus.');
    }

    /** Ulasan lama (hanya terhubung ke tabel servis) dicek lewat kode booking pemiliknya. */
    private function pastikanPenilaianMilik(Penilaian $penilaian): void
    {
        if ($this->isManager()) {
            return;
        }

        $milikBooking = $penilaian->service_booking_id
            && $this->bookingsUntukUser()->whereKey($penilaian->service_booking_id)->exists();
        $milikServis = Servis::untuk(auth()->user())->whereKey($penilaian->servis_id)->exists();

        abort_unless($milikBooking || $milikServis, 403);
    }
}
