<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HomeContent;
use App\Models\Project;
use App\Support\SeoTitle;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class ProjectController extends Controller
{
    public function index(): View
    {
        $contents = HomeContent::query()
            ->whereIn('section_key', ['projects_title', 'projects_text'])
            ->pluck('content_value', 'section_key');

        $title = $contents['projects_title'] ?? 'Proyek Kami';
        $description = $contents['projects_text'] ?? 'Sebagian proyek pilihan yang menunjukkan cara kami membantu klien mengubah ide menjadi hasil yang terukur.';
        $seoTitle = SeoTitle::withoutSuffix($title) ?: $title;

        return view('projects.index', [
            'title' => $title,
            'description' => $description,
            'projects' => Project::query()
                ->active()
                ->with('client')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'seoData' => new SEOData(
                title: $seoTitle,
                description: $description,
                url: route('projects.index'),
                type: 'website',
                schema: $this->breadcrumbSchema([
                    'Home' => route('home'),
                    'Proyek' => route('projects.index'),
                ]),
            ),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->isActive(), 404);

        $project->load('client');

        return view('projects.show', [
            'project' => $project,
            'related' => Project::query()
                ->active()
                ->with('client')
                ->whereKeyNot($project->getKey())
                ->when($project->client_id, fn ($query) => $query->where('client_id', $project->client_id))
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(3)
                ->get(),
            'seoData' => $project->getDynamicSEOData(),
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
