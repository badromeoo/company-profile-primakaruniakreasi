<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\HomeContent;
use App\Support\SeoTitle;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class ClientController extends Controller
{
    public function index(): View
    {
        $contents = HomeContent::query()
            ->whereIn('section_key', ['clients_title', 'clients_text'])
            ->pluck('content_value', 'section_key');

        $title = $contents['clients_title'] ?? 'Klien Kami';
        $description = $contents['clients_text'] ?? 'Kami dipercaya oleh instansi, UMKM, dan brand yang ingin tampil lebih profesional di dunia digital.';
        $seoTitle = SeoTitle::withoutSuffix($title) ?: $title;

        return view('clients.index', [
            'title' => $title,
            'description' => $description,
            'clients' => Client::query()
                ->active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'seoData' => new SEOData(
                title: $seoTitle,
                description: $description,
                url: route('clients.index'),
                type: 'website',
                schema: $this->breadcrumbSchema([
                    'Home' => route('home'),
                    'Klien' => route('clients.index'),
                ]),
            ),
        ]);
    }

    public function show(Client $client): View
    {
        abort_unless($client->isActive(), 404);

        return view('clients.show', [
            'client' => $client,
            'projects' => $client->projects()
                ->active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'seoData' => $client->getDynamicSEOData(),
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
