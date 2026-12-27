<?php

namespace App\Models;

use App\Support\ContentSanitizer;
use App\Support\SeoTitle;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;

#[Fillable(['name', 'slug', 'excerpt', 'content', 'website_url', 'is_active', 'sort_order'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory, HasSEO, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<Client>  $query
     * @return Builder<Client>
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
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    protected function content(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): string => app(ContentSanitizer::class)->sanitize($value),
        );
    }

    public function getDynamicSEOData(): SEOData
    {
        $url = route('clients.show', $this);
        $title = SeoTitle::withoutSuffix($this->name) ?: $this->name;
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
                        'Klien' => route('clients.index'),
                        $title => $url,
                    ]);
                }
            ),
        );
    }
}
