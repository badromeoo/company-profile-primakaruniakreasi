<?php

namespace App\Models;

use App\Support\ContentSanitizer;
use App\Support\SeoTitle;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'content',
    'client_id',
    'project_url',
    'completed_at',
    'is_featured',
    'is_active',
    'sort_order',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasSEO, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed_at' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    protected function content(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): string => app(ContentSanitizer::class)->sanitize($value),
        );
    }

    public function getDynamicSEOData(): SEOData
    {
        $url = route('projects.show', $this);
        $title = SeoTitle::withoutSuffix($this->title) ?: $this->title;
        $description = $this->excerpt ?: str()->limit(strip_tags((string) $this->content), 160);

        return new SEOData(
            title: $title,
            description: $description,
            url: $url,
            modified_time: $this->updated_at,
            type: 'website',
            schema: SchemaCollection::initialize()->addBreadcrumbs(
                function (BreadcrumbListSchema $breadcrumbs) use ($url, $title): BreadcrumbListSchema {
                    $breadcrumbs->breadcrumbs = collect();

                    return $breadcrumbs->prependBreadcrumbs([
                        'Home' => route('home'),
                        'Proyek' => route('projects.index'),
                        $title => $url,
                    ]);
                }
            ),
        );
    }
}
