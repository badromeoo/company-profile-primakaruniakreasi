<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HomeContent;
use App\Models\Service;
use App\Support\SeoTitle;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class ServiceController extends Controller
{
    public function index(): View
    {
        $contents = HomeContent::query()
            ->whereIn('section_key', ['services_title', 'services_subtitle'])
            ->pluck('content_value', 'section_key');

        $title = $contents['services_title'] ?? 'Layanan Kami';
        $description = $contents['services_subtitle'] ?? 'Solusi digital yang dirancang untuk membantu bisnis Anda tumbuh dan bekerja lebih efektif.';
        $seoTitle = SeoTitle::withoutSuffix($title) ?: $title;

        return view('services.index', [
            'title' => $title,
            'description' => $description,
            'services' => Service::query()
                ->active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'seoData' => new SEOData(
                title: $seoTitle,
                description: $description,
                url: route('services.index'),
                type: 'website',
                schema: $this->breadcrumbSchema([
                    'Home' => route('home'),
                    'Layanan' => route('services.index'),
                ]),
            ),
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->isActive(), 404);

        return view('services.show', [
            'service' => $service,
            'related' => Service::query()
                ->active()
                ->whereKeyNot($service->getKey())
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(3)
                ->get(),
            'seoData' => $service->getDynamicSEOData(),
        ]);
    }

    /**
     * @param  array<string, string>  $items
     */
    private function breadcrumbSchema(array $items): SchemaCollection
    {
        return SchemaCollection::initialize()->addBreadcrumbs(
            function (BreadcrumbListSchema $breadcrumbs) use ($items): BreadcrumbListSchema {
                $breadcrumbs->breadcrumbs = collect();

                return $breadcrumbs->prependBreadcrumbs($items);
            }
        );
    }
}
