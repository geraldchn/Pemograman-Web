<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Menampilkan daftar bengkel (Katalog Bengkel)
    // Menampilkan daftar bengkel (Katalog Bengkel)
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $bengkels = Bengkel::query()
            ->withCount('services')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->get()
            ->map(function ($bengkel) {
                $reviews = $bengkel->penilaians();
                if ($reviews instanceof \Illuminate\Database\Eloquent\Builder) {
                    $reviews = $reviews->get();
                }

                $bengkel->reviews = $reviews;
                $bengkel->reviews_count = $reviews->count();
                $bengkel->avg_rating = $reviews->isEmpty()
                    ? 0
                    : $reviews->avg(fn ($r) => (float) ($r->rating ?? $r->nilai ?? $r->skor ?? 0));

                return $bengkel;
            });

        return view('services.index', compact('bengkels'));
    }

    // Menampilkan daftar layanan & review milik bengkel yang dipilih
    public function show(Bengkel $bengkel, Request $request)
    {
        $search = trim((string) $request->input('search'));
        $kategori = trim((string) $request->input('kategori'));

        $services = $bengkel->services()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_layanan', 'like', "%{$search}%");
            })
            ->when($kategori !== '', function ($query) use ($kategori) {
                $query->whereRaw('LOWER(kategori) = ?', [strtolower($kategori)]);
            })
            ->orderBy('nama_layanan')
            ->get();

        $penilaians = $bengkel->penilaians();
        if ($penilaians instanceof \Illuminate\Database\Eloquent\Builder) {
            $penilaians = $penilaians->get();
        }

        $avgRating = $penilaians->isEmpty()
            ? 0
            : $penilaians->avg(fn ($r) => (float) ($r->rating ?? $r->nilai ?? $r->skor ?? 0));

        return view('services.show', compact('bengkel', 'services', 'penilaians', 'avgRating'));
    }

    // Menampilkan form tambah layanan umum (fallback)
    public function create()
    {
        return view('services.create');
    }

    // Menyimpan layanan dari form umum (otomatis kaitkan ke bengkel pertama jika ada)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan'   => 'required|string|max:255',
            'kategori'       => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'harga'          => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|integer|min:1',
        ]);

        $bengkelId = $request->input('bengkel_id') ?: Bengkel::query()
            ->when(! $request->user()->hasRole('admin'), fn ($q) => $q->where('user_id', $request->user()->id))
            ->value('id');

        if (!$bengkelId) {
            return back()
                ->withInput()
                ->withErrors(['bengkel_id' => 'Data bengkel belum tersedia.']);
        }

        $this->pastikanBoleh(Bengkel::findOrFail($bengkelId));
        $validated['bengkel_id'] = $bengkelId;

        Service::create($validated);

        return redirect()
            ->route('bengkels.show', $bengkelId)
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Menampilkan form tambah layanan khusus bengkel terpilih
    public function createForBengkel(Bengkel $bengkel)
    {
        $this->pastikanBoleh($bengkel);

        return view('services.create', compact('bengkel'));
    }

    // Menyimpan layanan baru langsung ke bengkel yang dipilih
    public function storeForBengkel(Request $request, Bengkel $bengkel)
    {
        $this->pastikanBoleh($bengkel);

        $validated = $request->validate([
            'nama_layanan'   => 'required|string|max:255',
            'kategori'       => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'harga'          => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|integer|min:1',
        ]);

        $validated['bengkel_id'] = $bengkel->id;

        Service::create($validated);

        return redirect()
            ->route('bengkels.show', $bengkel)
            ->with('success', "Layanan berhasil ditambahkan ke {$bengkel->nama}!");
    }

    // Menampilkan form edit layanan
    public function edit(Service $service)
    {
        $this->pastikanBoleh($service->bengkel);

        return view('services.edit', compact('service'));
    }

    // Memperbarui data layanan di database
    public function update(Request $request, Service $service)
    {
        $this->pastikanBoleh($service->bengkel);

        $validated = $request->validate([
            'nama_layanan'   => 'required|string|max:255',
            'kategori'       => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'harga'          => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|integer|min:1',
        ]);

        $service->update($validated);

        if ($service->bengkel_id) {
            return redirect()
                ->route('bengkels.show', $service->bengkel_id)
                ->with('success', 'Layanan berhasil diperbarui!');
        }

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Menghapus data layanan
    public function destroy(Service $service)
    {
        $this->pastikanBoleh($service->bengkel);

        $bengkelId = $service->bengkel_id;
        $service->delete();

        if ($bengkelId) {
            return redirect()
                ->route('bengkels.show', $bengkelId)
                ->with('success', 'Layanan berhasil dihapus!');
        }

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }

    /** Admin boleh semua; admin bengkel hanya layanan di bengkelnya sendiri. */
    private function pastikanBoleh(?Bengkel $bengkel): void
    {
        $user = auth()->user();

        abort_unless($user->hasRole('admin') || $bengkel?->user_id === $user->id, 403);
    }
}
