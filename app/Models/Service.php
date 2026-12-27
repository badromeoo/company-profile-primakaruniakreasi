<?php

namespace App\Models;

use App\Support\ContentSanitizer;
use App\Support\SeoTitle;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;

#[Fillable(['title', 'slug', 'excerpt', 'content', 'is_active', 'sort_order'])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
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
     * @param  Builder<Service>  $query
     * @return Builder<Service>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    protected function content(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): string => app(ContentSanitizer::class)->sanitize($value),
        );
    }

    public function getDynamicSEOData(): SEOData
    {
        $url = route('services.show', $this);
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
                        'Layanan' => route('services.index'),
                        $title => $url,
                    ]);
                }
            ),
        );
    }
}
