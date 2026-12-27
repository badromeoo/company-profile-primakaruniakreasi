<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<array<string, mixed>> $services */
        $services = [
            [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'excerpt' => 'Fast, secure, and scalable websites built around your business processes and your customer needs.',
                'content' => '<p>Kami membangun website yang cepat, aman, dan mudah dikelola sesuai kebutuhan operasional bisnis Anda.</p>'
                    .'<h2>Yang kami kerjakan</h2>'
                    .'<ul><li>Perancangan arsitektur dan pengalaman pengguna.</li><li>Pengembangan frontend responsif dan backend yang terukur.</li><li>Pengujian performa, keamanan, dan integrasi layanan.</li></ul>'
                    .'<p>Setiap tahap dikerjakan secara kolaboratif dengan tim Anda agar hasilnya sesuai tujuan bisnis.</p>',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Brand Identity',
                'slug' => 'brand-identity',
                'excerpt' => 'Clear and consistent visual identities that make your business recognizable across every customer touchpoint.',
                'content' => '<p>Identitas visual yang kuat membantu bisnis lebih mudah dikenali dan diingat oleh pelanggan.</p>'
                    .'<h2>Lingkup identitas</h2>'
                    .'<ul><li>Logo dan sistem visual dasar.</li><li>Palet warna, tipografi, dan panduan penerapan.</li><li>Aset pendukung untuk kanal digital dan cetak.</li></ul>',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Digital Strategy',
                'slug' => 'digital-strategy',
                'excerpt' => 'Practical technology guidance to help you prioritize investments, improve workflows, and plan sustainable growth.',
                'content' => '<p>Strategi digital membantu tim memilih prioritas yang berdampak dan menghindari pekerjaan yang tidak selaras dengan tujuan.</p>'
                    .'<h2>Pendekatan kami</h2>'
                    .'<ul><li>Memetakan tujuan bisnis dan kebutuhan audiens.</li><li>Menentukan prioritas kanal, konten, dan teknologi.</li><li>Menyusun indikator keberhasilan yang dapat diukur.</li></ul>',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($services as $service) {
            Service::withTrashed()->firstOrCreate(
                ['slug' => $service['slug']],
                $service,
            );
        }
    }
}
