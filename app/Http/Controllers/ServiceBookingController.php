<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\Laptop;
use App\Models\ServiceBooking;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceBookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isManager = $user->hasRole('admin', 'admin_bengkel', 'teknisi');

        $bookings = ServiceBooking::with(['laptop.owner', 'pembayaran', 'penilaian'])
            ->when(! $isManager, fn($q) => $q->whereHas('laptop', fn($l) => $l->where('user_id', $user->id)))
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        // Wajib berasal dari pemilihan bengkel di Service Catalog
        if (! $request->filled('bengkel_id')) {
            return redirect()
                ->route('services.index')
                ->with('info', 'Silakan pilih bengkel dan layanan terlebih dahulu dari Service Catalog.');
        }

        $selectedBengkel = Bengkel::with('services')->findOrFail($request->query('bengkel_id'));

        if (! $selectedBengkel->is_open) {
            return redirect()
                ->route('services.show', $selectedBengkel->id)
                ->with('error', 'Bengkel ini sedang tutup dan tidak menerima booking saat ini.');
        }

        $selectedService = $request->filled('service_id')
            ? $selectedBengkel->services->firstWhere('id', (int)$request->query('service_id'))
            : null;

        $laptops = Laptop::where('user_id', Auth::id())->get();

        return view('bookings.create', compact('laptops', 'selectedBengkel', 'selectedService'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'laptop_id'      => 'required|exists:laptops,id',
            'bengkel_id'     => 'required|exists:bengkels,id',
            'service_id'     => 'required|exists:services,id',
            'scheduled_at'   => 'required|date|after_or_equal:today',
            'service_method' => 'required|in:walk-in,on-site,delivery',
            'issue'          => 'required|string|min:5',
        ]);

        // Pastikan laptop yang dipilih benar-benar milik user yang sedang login
        $laptop = Laptop::where('id', $validated['laptop_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $bengkel = Bengkel::findOrFail($validated['bengkel_id']);
        $layanan = $bengkel->services()->find($validated['service_id']);

        if (! $layanan) {
            return back()->withInput()->with('error', 'Layanan tidak tersedia di bengkel tersebut.');
        }

        if (! $bengkel->is_open) {
            return back()->withInput()->with('error', 'Booking ditolak: Bengkel yang dipilih sedang tutup.');
        }

        if ($bengkel->kuotaTerpakai($validated['scheduled_at']) >= $bengkel->kuota_harian) {
            return back()->withInput()->with('error', 'Booking ditolak: Kuota harian bengkel pada tanggal tersebut sudah penuh.');
        }

        ServiceBooking::create([
            'user_id'        => Auth::id(),
            'laptop_id'      => $laptop->id,
            'bengkel_id'     => $bengkel->id,
            'workshop_name'  => $bengkel->nama,
            'service_name'   => $layanan->nama_layanan,
            'service_method' => $validated['service_method'],
            'issue'          => $validated['issue'],
            'scheduled_at'   => $validated['scheduled_at'],
            'total_cost'     => $layanan->harga,
            'status'         => 'received',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking servis berhasil dibuat dan masuk ke daftar Service!');
    }

    public function show(ServiceBooking $booking)
    {
        $user = Auth::user();
        $isManager = $user->hasRole('admin', 'admin_bengkel', 'teknisi');

        abort_if(! $isManager && $booking->laptop->user_id !== $user->id, 403);
        $booking->load(['laptop.owner', 'pembayaran', 'penilaian']);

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

        $bengkel = $booking->bengkel;

        if ($bengkel && $bengkel->kuotaTerpakai($validated['scheduled_at'], $booking->id) >= $bengkel->kuota_harian) {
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

        $kode = $booking->code();

        DB::transaction(function () use ($booking, $kode) {
            // Hapus data relasi anak dulu agar tidak kena error foreign key
            $booking->pembayaran()->delete();
            $booking->penilaian()->delete();
            $booking->updates()->reorder()->delete();
            Servis::where('kode_servis', $kode)->delete();

            // Query SQL DELETE murni ke tabel service_bookings
            $booking->delete();
        });

        return redirect()->route('bookings.index')
            ->with('success', "Booking {$kode} berhasil dibatalkan dan dihapus permanen.");
    }
}
