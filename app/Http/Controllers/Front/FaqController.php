<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\HomeContent;
use App\Support\SeoTitle;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class FaqController extends Controller
{
    public function index(): View
    {
        $contents = HomeContent::query()
            ->whereIn('section_key', ['faq_title', 'faq_text'])
            ->pluck('content_value', 'section_key');

        $title = $contents['faq_title'] ?? 'FAQ';
        $description = $contents['faq_text'] ?? 'Jawaban atas pertanyaan yang paling sering kami terima soal proses, waktu pengerjaan, dan biaya.';
        $seoTitle = SeoTitle::withoutSuffix($title) ?: $title;

        return view('faq.index', [
            'title' => $title,
            'description' => $description,
            'faqs' => Faq::query()
                ->active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'seoData' => new SEOData(
                title: $seoTitle,
                description: $description,
                url: route('faq.index'),
                type: 'website',
                schema: SchemaCollection::initialize()->addBreadcrumbs(
                    function (BreadcrumbListSchema $breadcrumbs): BreadcrumbListSchema {
                        $breadcrumbs->breadcrumbs = collect();

                        return $breadcrumbs->prependBreadcrumbs([
                            'Home' => route('home'),
                            'FAQ' => route('faq.index'),
                        ]);
                    }
                ),
            ),
        ]);
    }
}
