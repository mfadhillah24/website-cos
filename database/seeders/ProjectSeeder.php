<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title'        => 'Aplikasi Kasir',
                'slug'         => 'aplikasi-kasir',
                'summary'      => 'Catat transaksi, cetak struk, dan pantau stok produk dalam satu aplikasi.',
                'description'  => "Aplikasi Point of Sale (POS) modern berbasis web yang dikembangkan khusus untuk mempermudah operasional kasir, manajemen inventaris, dan pencetakan bukti transaksi secara real-time.\n\nSistem ini dirancang dengan antarmuka yang intuitif dan cepat, cocok untuk kegiatan kewirausahaan mahasiswa maupun UMKM.",
                'status'       => 'Dikembangkan',
                'stack'        => ['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL'],
                'features'     => [
                    'Transaksi dan struk',
                    'Manajemen stok',
                    'Laporan harian',
                ],
                'icon'         => 'cash-register',
                'accent'       => 'blue',
                'cover_image'  => null,
                'repo_url'     => null,
                'demo_url'     => null,
                'sort_order'   => 1,
                'is_published' => true,
                'is_featured'  => true,
            ],
            [
                'title'        => 'Pencatatan Keuangan Panitia',
                'slug'         => 'pencatatan-keuangan-panitia',
                'summary'      => 'Catat pemasukan dan pengeluaran tiap kegiatan agar anggaran selalu jelas.',
                'description'  => "Platform transparansi keuangan kegiatan organisasi yang memungkinkan bendahara panitia mencatat setiap arus kas masuk dan keluar secara terstruktur.\n\nDilengkapi dengan perbandingan antara rencana anggaran biaya (RAB) dan realisasi aktual serta ekspor laporan siap cetak.",
                'status'       => 'Dikembangkan',
                'stack'        => ['Laravel', 'Livewire', 'Tailwind CSS', 'PostgreSQL'],
                'features'     => [
                    'Pemasukan dan pengeluaran',
                    'Anggaran vs realisasi',
                    'Laporan siap cetak',
                ],
                'icon'         => 'wallet',
                'accent'       => 'teal',
                'cover_image'  => null,
                'repo_url'     => null,
                'demo_url'     => null,
                'sort_order'   => 2,
                'is_published' => true,
                'is_featured'  => true,
            ],
            [
                'title'        => 'Game Rakit PC',
                'slug'         => 'game-rakit-pc',
                'summary'      => 'Belajar merakit komputer lewat permainan, komponen demi komponen.',
                'description'  => "Game simulasi edukatif yang mengajak pengguna mempelajari anatomi perangkat keras komputer (CPU, GPU, RAM, Motherboard, PSU) secara interaktif.\n\nDilengkapi dengan sistem validasi soket dan kompatibilitas daya untuk memberikan pengalaman belajar rakit PC yang realistis dan menyenangkan.",
                'status'       => 'Dikembangkan',
                'stack'        => ['Vue.js', 'HTML5 Canvas', 'Tailwind CSS', 'Vite'],
                'features'     => [
                    'Pasang komponen satu per satu',
                    'Cek kompatibilitas',
                    'Belajar hardware sambil main',
                ],
                'icon'         => 'gamepad',
                'accent'       => 'purple',
                'cover_image'  => null,
                'repo_url'     => null,
                'demo_url'     => null,
                'sort_order'   => 3,
                'is_published' => true,
                'is_featured'  => true,
            ],
        ];

        foreach ($projects as $item) {
            Project::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
