<?php

namespace Database\Seeders;

use App\Models\Bengkel;
use App\Models\ServiceBooking;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data contoh bengkel dan layanan. Aman dijalankan ulang: dilewati jika bengkel sudah ada. */
class BengkelSeeder extends Seeder
{
    public function run(): void
    {
        if (Bengkel::exists()) {
            return;
        }

        $admin = User::where('role', User::ROLE_ADMIN)->first();

        if (! $admin) {
            $this->command?->warn('BengkelSeeder dilewati: belum ada user dengan role admin.');

            return;
        }

        $layanan = [
            ['Ganti Thermal Paste & Deep Cleaning', 'Hardware', 150000, 2],
            ['Install Ulang Windows 11 + Office', 'Software', 120000, 3],
            ['Upgrade RAM DDR4 8GB', 'Hardware', 450000, 1],
            ['Ganti LCD Laptop 14 Inch', 'Hardware', 950000, 24],
        ];

        foreach ([['Batam Laptop Center', 'Batam Center, Batam', 5, true],
                  ['Nagoya Tech Repair', 'Nagoya, Batam', 3, true],
                  ['Klinik Laptop Kepri', 'Sei Panas, Batam', 4, false]] as [$nama, $alamat, $kuota, $buka]) {
            $bengkel = Bengkel::create([
                'user_id' => $admin->id, 'nama' => $nama, 'alamat' => $alamat, 'telepon' => '081200000000',
                'jam_buka' => '09:00', 'jam_tutup' => '18:00', 'kuota_harian' => $kuota, 'is_open' => $buka,
            ]);

            foreach ($layanan as [$namaLayanan, $kategori, $harga, $jam]) {
                $bengkel->services()->create([
                    'nama_layanan' => $namaLayanan, 'kategori' => $kategori, 'harga' => $harga, 'estimasi_waktu' => $jam,
                ]);
            }

            ServiceBooking::whereNull('bengkel_id')->where('workshop_name', $nama)->update(['bengkel_id' => $bengkel->id]);
        }
    }
}
