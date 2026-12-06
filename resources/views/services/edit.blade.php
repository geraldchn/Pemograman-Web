@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <h2 class="mb-0">Edit Layanan</h2>
        <a href="{{ $service->bengkel_id ? route('bengkels.show', $service->bengkel_id) : route('services.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_layanan" class="form-label">Nama Layanan</label>
                    <input type="text"
                           class="form-control @error('nama_layanan') is-invalid @enderror"
                           id="nama_layanan"
                           name="nama_layanan"
                           value="{{ old('nama_layanan', $service->nama_layanan) }}"
                           required>
                    @error('nama_layanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text"
                           class="form-control @error('kategori') is-invalid @enderror"
                           id="kategori"
                           name="kategori"
                           placeholder="Contoh: Hardware / Software"
                           value="{{ old('kategori', $service->kategori) }}"
                           required>
                    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="number"
                           class="form-control @error('harga') is-invalid @enderror"
                           id="harga"
                           name="harga"
                           value="{{ old('harga', $service->harga) }}"
                           required>
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="estimasi_waktu" class="form-label">Estimasi Waktu (Jam)</label>
                    <input type="number"
                           class="form-control @error('estimasi_waktu') is-invalid @enderror"
                           id="estimasi_waktu"
                           name="estimasi_waktu"
                           value="{{ old('estimasi_waktu', $service->estimasi_waktu) }}"
                           required>
                    @error('estimasi_waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                              id="deskripsi"
                              name="deskripsi"
                              rows="3">{{ old('deskripsi', $service->deskripsi) }}</textarea>
                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection