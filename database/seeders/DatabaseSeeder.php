<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Staf Admin Aptika
        User::updateOrCreate(
            ['email' => 'admin@aptika.banyumas.go.id'],
            [
                'name' => 'Staf Teknis Aptika',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Master Data Kategori Layanan
        $categories = [
            ['name' => 'Jaringan & Internet OPD', 'description' => 'Gangguan koneksi intranet/internet antar-OPD dan kecamatan'],
            ['name' => 'Aplikasi & Website Daerah', 'description' => 'Bug, error, atau kendala akses pada sistem informasi pemerintah daerah'],
            ['name' => 'Permintaan Subdomain & Hosting', 'description' => 'Pengajuan subdomain *.banyumaskab.go.id dan alokasi server'],
            ['name' => 'Akun Email Dinas & TTE', 'description' => 'Pembuatan/reset akun email resmi dinas dan kendala Tanda Tangan Elektronik'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}