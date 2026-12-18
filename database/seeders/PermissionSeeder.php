<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'pages', 'name' => 'Berita & Halaman', 'description' => 'Mengelola berita desa, agenda kegiatan, dan pengumuman.'],
            ['slug' => 'finances', 'name' => 'Transparansi APBDes', 'description' => 'Mengelola anggaran APBDes dan bukti realisasi fisik.'],
            ['slug' => 'stats', 'name' => 'Statistik & Sensus', 'description' => 'Mengelola data demografi dan sensus penduduk per tahun.'],
            ['slug' => 'structures', 'name' => 'Struktur & Lembaga', 'description' => 'Mengelola data aparatur pemerintah desa dan lembaga desa.'],
            ['slug' => 'services', 'name' => 'Layanan Administrasi', 'description' => 'Mengelola jenis layanan surat, syarat, dan formulir.'],
            ['slug' => 'potentials', 'name' => 'Lapak & Potensi Desa', 'description' => 'Mengelola katalog UMKM, pertanian, wisata, dan peternakan.'],
            ['slug' => 'galleries', 'name' => 'Galeri Kegiatan', 'description' => 'Mengelola dokumentasi foto kegiatan desa.'],
            ['slug' => 'complaints', 'name' => 'Pengaduan Warga', 'description' => 'Meninjau, memproses, dan menanggapi pengaduan warga.'],
            ['slug' => 'infos', 'name' => 'Identitas & Kontak Desa', 'description' => 'Mengelola alamat, kontak resmi, dan jam operasional desa.'],
        ];

        foreach ($permissions as $permission) {
            Permission::query()->updateOrCreate(
                ['slug' => $permission['slug']],
                $permission,
            );
        }
    }
}
