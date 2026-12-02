<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisualLayout extends Model
{
    public const TYPE_PAGE = 'page';
    public const TYPE_CUSTOM_PAGE = 'custom_page';
    public const TYPE_HEADER = 'header';
    public const TYPE_FOOTER = 'footer';
    public const TYPE_GLOBAL_STYLES = 'global_styles';

    protected $table = 'visual_builder_layouts';

    protected $primaryKey = 'layout_id';

    protected $fillable = [
        'theme_code',
        'locale',
        'target_type',
        'target_code',
        'title',
        'slug',
        'status',
        'content_json',
        'draft_json',
        'custom_css',
        'meta_json',
        'updated_by',
    ];

    protected $casts = [
        'status' => 'boolean',
        'content_json' => 'array',
        'draft_json' => 'array',
        'meta_json' => 'array',
    ];

    public function revisions(): HasMany
    {
        return $this->hasMany(VisualRevision::class, 'layout_id', 'layout_id')
            ->orderByDesc('revision_id');
    }

    public function activePayload(bool $preferDraft = false): ?array
    {
        if ($preferDraft && is_array($this->draft_json)) {
            return $this->draft_json;
        }

        return is_array($this->content_json) ? $this->content_json : null;
    }

    public static function forTarget(string $themeCode, string $targetType, string $targetCode, ?string $locale = null): ?self
    {
        $locale = $locale ?: app()->getLocale();
        $candidates = array_values(array_unique([$locale, '*']));

        $matches = static::query()
            ->whereIn('theme_code', [$themeCode, '*'])
            ->whereIn('locale', $candidates)
            ->where('target_type', $targetType)
            ->where('target_code', $targetCode)
            ->get();

        if ($matches->isEmpty()) {
            return null;
        }

        // Priority: (theme, locale) -> (theme, *) -> (*, locale) -> (*, *)
        foreach ([[$themeCode, $locale], [$themeCode, '*'], ['*', $locale], ['*', '*']] as [$t, $l]) {
            $hit = $matches->first(fn (self $m): bool => $m->theme_code === $t && ($m->locale ?: '*') === $l);
            if ($hit) {
                return $hit;
            }
        }

        return $matches->first();
    }

    public static function exactTarget(string $themeCode, string $locale, string $targetType, string $targetCode): ?self
    {
        return static::query()
            ->where('theme_code', $themeCode)
            ->where('locale', $locale)
            ->where('target_type', $targetType)
            ->where('target_code', $targetCode)
            ->first();
    }
}
