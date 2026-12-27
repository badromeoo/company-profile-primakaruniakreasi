<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var array<string, int> $clientIds */
        $clientIds = Client::withTrashed()->pluck('id', 'slug')->all();

        /** @var list<array<string, mixed>> $projects */
        $projects = [
            [
                'title' => 'Portal Layanan Nusantara Sehat',
                'slug' => 'portal-layanan-nusantara-sehat',
                'excerpt' => 'Portal informasi layanan yang terstruktur untuk memudahkan masyarakat menemukan jadwal dan layanan kesehatan.',
                'content' => '<p>Proyek ini berfokus pada penyederhanaan informasi layanan agar mudah diakses dari perangkat seluler.</p><h2>Hasil utama</h2><ul><li>Struktur navigasi layanan yang lebih jelas.</li><li>Tampilan responsif dengan keterbacaan yang baik.</li><li>Pengelolaan konten yang mudah dilakukan tim internal.</li></ul>',
                'client' => 'nusantara-sehat',
                'project_url' => null,
                'completed_at' => '2026-10-15',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Company Profile Karya Mandiri',
                'slug' => 'company-profile-karya-mandiri',
                'excerpt' => 'Company profile yang menampilkan layanan, portofolio, dan keunggulan perusahaan secara profesional.',
                'content' => '<p>Karya Mandiri membutuhkan wajah digital yang mampu menjelaskan layanan perusahaan secara ringkas kepada calon pelanggan.</p><p>Kami menyusun alur informasi dari pengenalan perusahaan hingga portofolio proyek dan kontak.</p>',
                'client' => 'karya-mandiri',
                'project_url' => null,
                'completed_at' => '2026-08-20',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Optimasi Website Bumi Digital',
                'slug' => 'optimasi-website-bumi-digital',
                'excerpt' => 'Peningkatan kecepatan website dan fondasi SEO untuk mendukung pertumbuhan trafik organik.',
                'content' => '<p>Proyek optimasi mencakup audit performa, perbaikan struktur halaman, dan penyempurnaan metadata utama.</p><p>Hasilnya, halaman lebih cepat dimuat dan konten lebih mudah dipahami pengunjung maupun mesin pencari.</p>',
                'client' => 'bumi-digital',
                'project_url' => null,
                'completed_at' => '2026-06-10',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($projects as $project) {
            Project::withTrashed()->firstOrCreate(
                ['slug' => $project['slug']],
                [
                    'title' => $project['title'],
                    'excerpt' => $project['excerpt'],
                    'content' => $project['content'],
                    'client_id' => $clientIds[$project['client']] ?? null,
                    'project_url' => $project['project_url'],
                    'completed_at' => $project['completed_at'],
                    'is_featured' => $project['is_featured'],
                    'is_active' => $project['is_active'],
                    'sort_order' => $project['sort_order'],
                ],
            );
        }
    }
}
