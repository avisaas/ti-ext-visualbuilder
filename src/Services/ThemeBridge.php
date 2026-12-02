<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

use Igniter\Main\Classes\Theme;
use Igniter\Main\Classes\ThemeManager;
use Igniter\System\Classes\ComponentManager;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component as BladeComponent;
use Livewire\Component as LivewireComponent;
use Livewire\Livewire;
use Throwable;

class ThemeBridge
{
    public function getActiveTheme(): ?Theme
    {
        try {
            return resolve(ThemeManager::class)->getActiveTheme();
        } catch (Throwable) {
            return null;
        }
    }

    public function getActiveThemeCode(): string
    {
        return $this->getActiveTheme()?->getName() ?: 'default';
    }

    public function getAvailableLocales(): array
    {
        $list = [
            ['code' => '*', 'name' => LangHelper::t('studio.locale_default')],
        ];

        try {
            if (class_exists(\Igniter\System\Models\Language::class)) {
                $langs = \Igniter\System\Models\Language::query()->where('status', 1)->get(['code', 'name']);
                foreach ($langs as $lang) {
                    $list[] = ['code' => (string) $lang->code, 'name' => (string) $lang->name.' ('.$lang->code.')'];
                }
            }
        } catch (Throwable) {
            // Optional Language query fallback
        }

        if (count($list) === 1) {
            $list[] = ['code' => 'en', 'name' => 'English (en)'];
        }

        return $list;
    }

    public function getDefaultLocationSlug(): string
    {
        try {
            if (class_exists(\Igniter\Local\Models\Location::class)) {
                $loc = \Igniter\Local\Models\Location::query()->whereIsEnabled()->orderByDesc('is_default')->first()
                    ?? \Igniter\Local\Models\Location::query()->whereIsEnabled()->first();
                if ($loc && !empty($loc->permalink_slug)) {
                    return (string) $loc->permalink_slug;
                }
            }
        } catch (Throwable) {
            // Optional ti-ext-local
        }

        return 'default';
    }

    public function getThemePages(): array
    {
        $theme = $this->getActiveTheme();
        if (!$theme) {
            return [];
        }

        $pages = [];
        foreach ($theme->listPages() as $page) {
            $code = str_replace('/', '.', $page->getBaseFileName());
            $title = (string) ($page->title ?? $code);
            if (str_contains($title, '::')) {
                $translated = lang($title);
                if (is_string($translated) && $translated !== $title) {
                    $title = $translated;
                }
            }

            $permalink = (string) ($page->permalink ?? '/'.$code);
            $pages[] = [
                'code' => $code,
                'file' => $page->getBaseFileName(),
                'title' => $title,
                'permalink' => $permalink,
                'layout' => (string) ($page->layout ?? 'default'),
                'is_dynamic' => str_contains($permalink, ':'),
            ];
        }

        usort($pages, function (array $a, array $b): int {
            if ($a['code'] === 'home') {
                return -1;
            }
            if ($b['code'] === 'home') {
                return 1;
            }

            return strcmp($a['code'], $b['code']);
        });

        return $pages;
    }

    public function getPagePreviewUrl(string $targetType, string $targetCode, ?string $slug = null): string
    {
        if ($targetType === 'custom_page' && $slug) {
            return url(ltrim($slug, '/'));
        }

        if ($targetType === 'header' || $targetType === 'footer' || $targetType === 'global_styles') {
            return rtrim(url('/'), '/').'/';
        }

        $locSlug = $this->getDefaultLocationSlug();
        if ($targetCode === 'home') {
            return rtrim(url('/'), '/').'/';
        }

        try {
            if (Route::has('igniter.theme.'.$targetCode) && function_exists('page_url')) {
                return (string) page_url($targetCode, ['location' => $locSlug]);
            }
        } catch (Throwable) {
            // Fall back to permalink resolution below
        }

        foreach ($this->getThemePages() as $page) {
            if ($page['code'] === $targetCode) {
                $permalink = $page['permalink'];
                if ($permalink === '/' || $permalink === '') {
                    return rtrim(url('/'), '/').'/';
                }
                if (!str_contains($permalink, ':')) {
                    return url(ltrim($permalink, '/'));
                }

                $clean = str_replace([':location?', ':location'], [$locSlug.'/', $locSlug], $permalink);
                $clean = preg_replace('/:[^\/?]+\?/', '', $clean) ?? '/';
                $clean = preg_replace('/\/+/', '/', $clean) ?? '/';
                if (str_contains($clean, ':')) {
                    return rtrim(url('/'), '/').'/';
                }

                return url(ltrim($clean, '/'));
            }
        }

        return rtrim(url('/'), '/').'/';
    }

    public function resolveThemeNamespaces(): array
    {
        $namespaces = [];
        $theme = $this->getActiveTheme();
        if ($theme) {
            $namespaces[] = $theme->getName();
            if ($theme->hasParent() && $parent = $theme->getParent()) {
                $namespaces[] = $parent->getName();
            }
        }

        foreach (['igniter-orange', 'tipowerup-orange-tw'] as $fallback) {
            if (!in_array($fallback, $namespaces, true)) {
                $namespaces[] = $fallback;
            }
        }

        return $namespaces;
    }

    public function ensureLocationContext(): void
    {
        try {
            if (class_exists(\Igniter\Local\Facades\Location::class) && class_exists(\Igniter\Local\Models\Location::class)) {
                if (!\Igniter\Local\Facades\Location::current()) {
                    $locModel = \Igniter\Local\Models\Location::query()->whereIsEnabled()->orderByDesc('is_default')->first()
                        ?? \Igniter\Local\Models\Location::query()->whereIsEnabled()->first();
                    if ($locModel) {
                        \Igniter\Local\Facades\Location::setCurrent($locModel);
                    }
                }
            }
        } catch (Throwable) {
            // Optional ti-ext-local may not be active
        }
    }

    public function renderTastyIgniterWidget(string $shortCode, array $settings = [], string $blockId = 'vb'): string
    {
        $this->ensureLocationContext();

        $manager = resolve(ComponentManager::class);
        $alias = preg_replace('/[^A-Za-z0-9_]/', '', $blockId) ?: 'vb';

        $candidates = str_contains($shortCode, '::')
            ? [$shortCode]
            : array_map(fn (string $ns): string => $ns.'::'.$shortCode, $this->resolveThemeNamespaces());

        foreach ($candidates as $fullCode) {
            try {
                if ($manager->hasComponent($fullCode)) {
                    $className = $manager->resolve($fullCode);
                    if (is_subclass_of($className, LivewireComponent::class)) {
                        $merged = $settings;
                        if (function_exists('controller') && controller()) {
                            $ctrl = controller();
                            if (method_exists($ctrl, 'getConfiguredComponent')) {
                                $merged = array_merge($ctrl->getConfiguredComponent($fullCode), $settings);
                            }
                            if (method_exists($ctrl, 'getPage')) {
                                $ctrl->getPage()?->setConfigurableComponentProperties($fullCode.' '.$alias, $merged);
                            }
                        }

                        return Livewire::mount($fullCode, array_merge($merged, ['alias' => $alias]));
                    }

                    if (is_subclass_of($className, BladeComponent::class)) {
                        return $this->renderBladeComponent($fullCode, $settings);
                    }
                }

                if ($this->livewireExists($fullCode)) {
                    return Livewire::mount($fullCode, $settings);
                }

                $bladeTag = $this->renderBladeComponent($fullCode, $settings);
                if ($bladeTag !== '') {
                    return $bladeTag;
                }
            } catch (HttpResponseException $redirectEx) {
                $isStudioOrEditor = request()->query('vb_editor') === '1' || request()->is('admin/*') || str_contains(request()->path(), 'visualbuilder/api');
                if (!$isStudioOrEditor) {
                    throw $redirectEx;
                }

                return '<div class="vb-widget-notice"><i class="fa fa-shopping-bag"></i> '.e(LangHelper::t('runtime.checkout_preview_notice')).'</div>';
            } catch (Throwable $e) {
                if (str_contains($fullCode, $this->getActiveThemeCode())) {
                    $msg = $e->getMessage() ?: class_basename($e);
                    return '<div class="vb-widget-notice">Widget <strong>'.e($shortCode).'</strong>: '.e($msg).'</div>';
                }
            }
        }

        return '<div class="vb-widget-notice">'.LangHelper::t('runtime.widget_unavailable', ['code' => e($shortCode), 'theme' => e($this->getActiveThemeCode())]).'</div>';
    }

    private function livewireExists(string $name): bool
    {
        try {
            $registry = app('livewire');
            if (method_exists($registry, 'getClass')) {
                $cls = $registry->getClass($name);
                return is_string($cls) && class_exists($cls);
            }
        } catch (Throwable) {
            return false;
        }

        return false;
    }

    private function renderBladeComponent(string $fullCode, array $settings): string
    {
        try {
            $bindings = [];
            foreach ($settings as $key => $value) {
                if (preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', (string) $key)) {
                    $attrName = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '-$0', (string) $key));
                    $attrName = str_replace('_', '-', $attrName);
                    $bindings[] = sprintf(':%s="$__vbSettings[\'%s\']"', $attrName, $key);
                }
            }

            return trim(Blade::render(
                sprintf('<x-%s %s />', $fullCode, implode(' ', $bindings)),
                ['__vbSettings' => $settings],
                deleteCachedView: false,
            ));
        } catch (Throwable) {
            return '';
        }
    }

    public function getOriginalThemeIncludeFile(string $relativePath): ?string
    {
        $theme = $this->getActiveTheme();
        if (!$theme) {
            return null;
        }

        $candidate = rtrim($theme->getSourcePath(), '/').'/'.ltrim($relativePath, '/');
        if (is_file($candidate)) {
            return $candidate;
        }

        if ($theme->hasParent() && $parent = $theme->getParent()) {
            $parentCandidate = rtrim($parent->getSourcePath(), '/').'/'.ltrim($relativePath, '/');
            if (is_file($parentCandidate)) {
                return $parentCandidate;
            }
        }

        return null;
    }
}
