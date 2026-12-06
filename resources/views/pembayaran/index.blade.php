@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Pengelolaan Pembayaran Layanan Servis</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (auth()->user()->hasRole('admin'))
    <div class="card mb-4">
        <div class="card-header fw-bold">Input Pembayaran Servis</div>
        <div class="card-body">
            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Booking Servis</label>
                        <select name="service_booking_id" class="form-select" required>
                            <option value="">-- Pilih Booking Servis --</option>
                            @foreach ($bookingList as $booking)
                                <option value="{{ $booking->id }}" {{ old('service_booking_id') == $booking->id ? 'selected' : '' }}>
                                    #{{ $booking->id }} - {{ \Illuminate\Support\Str::limit($booking->issue, 40) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kode Referensi</label>
                        <input type="text" name="kode_referensi" class="form-control" value="{{ old('kode_referensi') }}" placeholder="Contoh: PAY-001" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" placeholder="Nama pelanggan" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah Tagihan (Rp)</label>
                        <input type="number" step="0.01" min="0" name="jumlah_tagihan" class="form-control" value="{{ old('jumlah_tagihan') }}" placeholder="150000" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    @endif

    <div class="card">
        <div class="card-header fw-bold">Daftar Pembayaran Servis</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Booking</th>
                        <th>Pelanggan</th>
                        <th>Tagihan</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaranList as $item)
                        <tr>
                            <td>{{ $item->kode_referensi }}</td>
                            <td>#{{ $item->service_booking_id }}</td>
                            <td>{{ $item->nama_pelanggan }}</td>
                            <td>Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
                            <td>{{ $item->metode_pembayaran }}</td>
                            <td>{{ $item->status_pembayaran }}</td>
                            <td>
                                @if (auth()->user()->hasRole('admin'))
                                    <form action="{{ route('pembayaran.status', $item->id) }}" method="POST" class="d-flex gap-2 mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status_pembayaran" class="form-select form-select-sm">
                                            @foreach (['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'] as $status)
                                                <option value="{{ $status }}" @selected($item->status_pembayaran === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-warning"
                                                onclick="document.getElementById('edit-bayar-{{ $item->id }}').classList.toggle('d-none')">Edit</button>
                                        <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                @elseif ($item->status_pembayaran === 'Belum Bayar')
                                    <form action="{{ route('pembayaran.konfirmasi', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-primary">Saya sudah bayar</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @if (auth()->user()->hasRole('admin'))
                            <tr id="edit-bayar-{{ $item->id }}" class="d-none">
                                <td colspan="7">
                                    <form action="{{ route('pembayaran.update', $item->id) }}" method="POST" class="row g-2 align-items-end">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-3">
                                            <label class="form-label">Kode Referensi</label>
                                            <input type="text" name="kode_referensi" value="{{ $item->kode_referensi }}" class="form-control" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Nama Pelanggan</label>
                                            <input type="text" name="nama_pelanggan" value="{{ $item->nama_pelanggan }}" class="form-control" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Tagihan (Rp)</label>
                                            <input type="number" step="0.01" min="0" name="jumlah_tagihan" value="{{ $item->jumlah_tagihan }}" class="form-control" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Metode</label>
                                            <select name="metode_pembayaran" class="form-select">
                                                @foreach (['Tunai', 'Transfer', 'E-Wallet'] as $metode)
                                                    <option value="{{ $metode }}" @selected($item->metode_pembayaran === $metode)>{{ $metode }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection