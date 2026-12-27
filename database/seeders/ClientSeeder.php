<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<array<string, mixed>> $clients */
        $clients = [
            [
                'name' => 'Nusantara Sehat',
                'slug' => 'nusantara-sehat',
                'excerpt' => 'Workspace digital untuk memperkenalkan layanan kesehatan yang lebih mudah diakses masyarakat.',
                'content' => '<p>Nusantara Sehat membutuhkan kanal informasi yang ramah pengguna untuk memperkenalkan layanan dan jadwal konsultasinya.</p><p>Kami membantu merancang struktur informasi, identitas visual, dan situs yang mudah diperbarui oleh tim internal.</p>',
                'website_url' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Karya Mandiri',
                'slug' => 'karya-mandiri',
                'excerpt' => 'Company profile yang menonjolkan keahlian dan portofolio perusahaan pada sektor industri kreatif.',
                'content' => '<p>Karya Mandiri ingin menampilkan pengalaman serta kemampuan tim melalui profil perusahaan yang profesional.</p><p>Fokus pengerjaan mencakup navigasi yang jelas, portofolio proyek, dan halaman kontak yang terintegrasi.</p>',
                'website_url' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Bumi Digital',
                'slug' => 'bumi-digital',
                'excerpt' => 'Pendampingan strategi konten dan optimasi performa website untuk menjangkau lebih banyak pelanggan.',
                'content' => '<p>Bumi Digital mengembangkan layanan digital dan membutuhkan website yang cepat serta mudah ditemukan melalui pencarian.</p><p>Kami menyusun fondasi SEO, meningkatkan performa halaman, dan menyelaraskan konten dengan kebutuhan audiens.</p>',
                'website_url' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($clients as $client) {
            Client::withTrashed()->firstOrCreate(
                ['slug' => $client['slug']],
                $client,
            );
        }
    }
}
