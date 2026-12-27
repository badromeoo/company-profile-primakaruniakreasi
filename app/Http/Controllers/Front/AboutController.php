<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HomeContent;
use App\Support\SeoTitle;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $contents = HomeContent::query()
            ->whereIn('section_key', ['about_title', 'about_text', 'about_body'])
            ->pluck('content_value', 'section_key');

        $title = $contents['about_title'] ?? 'Tentang Kami';
        $description = $contents['about_text'] ?? 'Kami adalah tim profesional yang berkomitmen membantu bisnis Anda tumbuh di dunia digital.';
        $aboutBody = $contents['about_body'] ?? '<p>PRIMA Karunia Kreasi membantu bisnis membangun kehadiran digital yang jelas, terpercaya, dan berdampak.</p>';
        $seoTitle = SeoTitle::withoutSuffix($title) ?: $title;

        return view('about', [
            'title' => $title,
            'description' => $description,
            'aboutBody' => $aboutBody,
            'seoData' => new SEOData(
                title: $seoTitle,
                description: $description,
                url: route('about'),
                type: 'website',
                schema: SchemaCollection::initialize()->addBreadcrumbs(
                    function (BreadcrumbListSchema $breadcrumbs): BreadcrumbListSchema {
                        $breadcrumbs->breadcrumbs = collect();

                        return $breadcrumbs->prependBreadcrumbs([
                            'Home' => route('home'),
                            'Tentang Kami' => route('about'),
                        ]);
                    }
                ),
            ),
        ]);
    }
}
