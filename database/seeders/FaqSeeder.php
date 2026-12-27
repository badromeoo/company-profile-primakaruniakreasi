<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var list<array<string, mixed>> $faqs */
        $faqs = [
            [
                'question' => 'Berapa lama proses pengerjaan sebuah website?',
                'answer' => 'Durasi bergantung pada cakupan fitur dan kesiapan konten. Website company profile biasanya memerlukan 2–4 minggu setelah kebutuhan dan materi disepakati.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'question' => 'Apakah tim dapat membantu menyusun konten website?',
                'answer' => 'Ya. Kami dapat membantu menyusun struktur halaman, ringkasan layanan, dan arahan konten agar pesan bisnis tersampaikan dengan jelas.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'question' => 'Apakah website dapat dikelola sendiri oleh tim internal?',
                'answer' => 'Ya. Kami menyediakan pengelolaan konten melalui CMS yang mudah digunakan, termasuk panduan singkat untuk tim admin.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'question' => 'Bagaimana dengan domain, hosting, dan pemeliharaan?',
                'answer' => 'Kami dapat membantu menyiapkan domain dan hosting yang sesuai kebutuhan, serta menyediakan opsi pemeliharaan berkala setelah website diluncurkan.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'question' => 'Apakah website akan dioptimalkan untuk mesin pencari?',
                'answer' => 'Ya. Struktur halaman, kecepatan, metadata, sitemap, dan konten dasar dioptimalkan agar website mudah ditemukan melalui pencarian.',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::withTrashed()->firstOrCreate(
                ['question' => $faq['question']],
                $faq,
            );
        }
    }
}
