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
    public function pembayaranIndex()
    {
        $user = auth()->user();
        $bookings = ServiceBooking::query()
            ->when(! $user->hasRole('admin'), fn ($q) => $q->whereHas('laptop', fn ($l) => $l->where('user_id', $user->id)));

        // Tagihan booking yang batal disembunyikan, kecuali sudah Lunas (riwayat uang masuk).
        $pembayaranList = Pembayaran::whereIn('service_booking_id', (clone $bookings)->select('id'))
            ->where(fn ($q) => $q->where('status_pembayaran', 'Lunas')
                ->orWhereIn('service_booking_id', ServiceBooking::where('status', '!=', 'cancelled')->select('id')))
            ->latest()
            ->get();
        $bookingList = $bookings->where('status', '!=', 'cancelled')->orderByDesc('id')->get();

        return view('pembayaran.index', compact('pembayaranList', 'bookingList'));
    }

    public function updatePembayaran(Request $request, Pembayaran $pembayaran)
    {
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
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }

    /** Pelanggan menandai tagihannya sudah dibayar; admin yang memverifikasi jadi Lunas. */
    public function konfirmasiPembayaran(Pembayaran $pembayaran)
    {
        $booking = ServiceBooking::findOrFail($pembayaran->service_booking_id);
        abort_unless($booking->laptop->user_id === auth()->id(), 403);

        if ($pembayaran->status_pembayaran !== 'Belum Bayar') {
            return back()->withErrors(['status' => 'Tagihan ini sudah dikonfirmasi.']);
        }

        $pembayaran->update(['status_pembayaran' => 'Menunggu Verifikasi']);

        return redirect()->route('pembayaran.index')->with('success', 'Konfirmasi terkirim, menunggu verifikasi admin.');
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

        Pembayaran::create([
            'service_booking_id' => $validated['service_booking_id'],
            'kode_referensi' => $validated['kode_referensi'],
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'jumlah_tagihan' => $validated['jumlah_tagihan'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => 'Belum Bayar',
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran layanan servis berhasil disimpan.');
    }

    public function updateStatusPembayaran(Request $request, Pembayaran $pembayaran)
    {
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
        $servisList = Servis::untuk(auth()->user())->orderByDesc('id')->get();
        $penilaianList = Penilaian::whereIn('servis_id', $servisList->pluck('id'))->latest()->get();

        return view('penilaian.index', compact('penilaianList', 'servisList'));
    }

    public function storePenilaian(Request $request)
    {
        $validated = $request->validate([
            'servis_id' => 'required|integer|exists:servis,id',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
        ]);

        $this->pastikanServisMilik($validated['servis_id']);

        Penilaian::create([
            'servis_id' => $validated['servis_id'],
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian layanan servis berhasil dikirim.');
    }

    public function updatePenilaian(Request $request, Penilaian $penilaian)
    {
        $this->pastikanServisMilik($penilaian->servis_id);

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
        $this->pastikanServisMilik($penilaian->servis_id);

        $penilaian->delete();

        return redirect()->route('penilaian.index')
            ->with('success', 'Ulasan penilaian berhasil dihapus.');
    }

    private function pastikanServisMilik(int|string $servisId): void
    {
        abort_unless(Servis::untuk(auth()->user())->whereKey($servisId)->exists(), 403);
    }
}
