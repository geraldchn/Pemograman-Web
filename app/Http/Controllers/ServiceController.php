<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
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
            ->get();

        return view('services.index', compact('bengkels'));
    }

    // Menampilkan daftar layanan milik bengkel yang dipilih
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

        return view('services.show', compact('bengkel', 'services'));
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

        $bengkelId = $request->input('bengkel_id') ?: Bengkel::query()->value('id');

        if (!$bengkelId) {
            return back()
                ->withInput()
                ->withErrors(['bengkel_id' => 'Data bengkel belum tersedia.']);
        }

        $validated['bengkel_id'] = $bengkelId;

        Service::create($validated);

        return redirect()
            ->route('services.show', $bengkelId)
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Menampilkan form tambah layanan khusus bengkel terpilih
    public function createForBengkel(Bengkel $bengkel)
    {
        return view('services.create', compact('bengkel'));
    }

    // Menyimpan layanan baru langsung ke bengkel yang dipilih
    public function storeForBengkel(Request $request, Bengkel $bengkel)
    {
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
            ->route('services.show', $bengkel)
            ->with('success', "Layanan berhasil ditambahkan ke {$bengkel->nama}!");
    }

    // Menampilkan form edit layanan
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    // Memperbarui data layanan di database
    public function update(Request $request, Service $service)
    {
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
                ->route('services.show', $service->bengkel_id)
                ->with('success', 'Layanan berhasil diperbarui!');
        }

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Menghapus data layanan
    public function destroy(Service $service)
    {
        $bengkelId = $service->bengkel_id;
        $service->delete();

        if ($bengkelId) {
            return redirect()
                ->route('services.show', $bengkelId)
                ->with('success', 'Layanan berhasil dihapus!');
        }

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }
}