<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Obat;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $bebas = Kategori::create([
            'nama_kategori' => 'Obat Bebas',
            'keterangan'    => 'Obat yang bisa dibeli secara bebas tanpa resep dokter (ditandai logo lingkaran hijau).',
        ]);

        $terbatas = Kategori::create([
            'nama_kategori' => 'Obat Bebas Terbatas',
            'keterangan'    => 'Obat yang dapat dibeli tanpa resep dokter namun disertai peringatan khusus pada kemasannya (ditandai logo lingkaran biru).',
        ]);

        $keras = Kategori::create([
            'nama_kategori' => 'Obat Keras',
            'keterangan'    => 'Obat yang hanya boleh dibeli dan digunakan dengan resep dokter karena berisiko menimbulkan efek samping serius jika salah pakai (ditandai logo lingkaran merah dengan huruf K).',
        ]);

        Obat::create([
            'kode_obat'   => 'OBT-01',
            'nama_obat'   => 'Paracetamol',
            'harga'       => 12000,
            'stok'        => 100,
            'id_kategori' => $bebas->id_kategori,
        ]);

        Obat::create([
            'kode_obat'   => 'OBT-02',
            'nama_obat'   => 'Vitamin E',
            'harga'       => 115000,
            'stok'        => 100,
            'id_kategori' => $bebas->id_kategori,
        ]);

        Obat::create([
            'kode_obat'   => 'OBT-03',
            'nama_obat'   => 'Trihidrate',
            'harga'       => 200000,
            'stok'        => 100,
            'id_kategori' => $keras->id_kategori,
        ]);
    }
}

