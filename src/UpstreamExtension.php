<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder;

use Igniter\Flame\Support\Facades\Igniter;
use Igniter\Main\Template\Page as PageTemplate;
use Igniter\System\Classes\BaseExtension;
use Igniter\User\Facades\AdminAuth;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Override;
use RossiniPaolo\VisualBuilder\Models\VisualLayout;
use RossiniPaolo\VisualBuilder\Services\LangHelper;
use RossiniPaolo\VisualBuilder\Services\LayoutRenderer;
use RossiniPaolo\VisualBuilder\Services\StyleCompiler;
use RossiniPaolo\VisualBuilder\Services\ThemeBridge;
use Throwable;

class UpstreamExtension extends BaseExtension
{
    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->singleton(ThemeBridge::class);
        $this->app->singleton(StyleCompiler::class);
        $this->app->singleton(LayoutRenderer::class);
    }

    #[Override]
    public function boot(): void
    {
        $this->registerCustomPageRoutes();
        $this->registerFrontendHooks();
    }

    #[Override]
    public function registerNavigation(): array
    {
        return [
            'design' => [
                'child' => [
                    'visualbuilder' => [
                        'priority' => 5,
                        'class' => 'visualbuilder',
                        'href' => admin_url('rossinipaolo/visualbuilder/layouts'),
                        'title' => lang('rossinipaolo.visualbuilder::default.ext_name'),
                        'permission' => 'RossiniPaolo.VisualBuilder.*',
                    ],
                ],
            ],
        ];
    }

    #[Override]
    public function registerPermissions(): array
    {
        return [
            'RossiniPaolo.VisualBuilder.Manage' => [
                'group' => 'igniter::admin.permissions.name',
                'description' => 'rossinipaolo.visualbuilder::default.permission_manage',
            ],
        ];
    }

    private function registerCustomPageRoutes(): void
    {
        try {
            if (!Igniter::hasDatabase() || !Schema::hasTable('visual_builder_layouts')) {
                return;
            }

            $slugs = VisualLayout::query()
                ->where('target_type', VisualLayout::TYPE_CUSTOM_PAGE)
                ->pluck('slug')
                ->filter()
                ->unique();

            if ($slugs->isEmpty()) {
                return;
            }

            Route::middleware(config('igniter-routes.middleware', ['web', 'igniter']))
                ->domain(config('igniter-routes.domain'))
                ->name('rossinipaolo.visualbuilder.page.')
                ->prefix(Igniter::uri())
                ->group(function (Router $router) use ($slugs): void {
                    foreach ($slugs as $slug) {
                        $clean = ltrim((string) $slug, '/');
                        if ($clean !== '') {
                            $router->pagic($clean)->name(str_replace('/', '.', $clean));
                        }
                    }
                });
        } catch (Throwable) {
            // Skip gracefully during pre-migration artisan commands
        }
    }

    private function registerFrontendHooks(): void
    {
        $extensionRoot = dirname(__DIR__);

        Event::listen('main.controller.beforeRemap', function ($controller) use ($extensionRoot): void {
            if (Igniter::runningInAdmin()) {
                return;
            }

            try {
                if (!Igniter::hasDatabase() || !Schema::hasTable('visual_builder_layouts')) {
                    return;
                }

                $bridge = resolve(ThemeBridge::class);
                $theme = $bridge->getActiveTheme();
                if (!$theme) {
                    return;
                }

                $themeCode = $theme->getName();
                $isAuthorizedEditor = $this->isEditorRequest();
                $editorTargetType = (string) request()->query('vb_type', '');
                $locale = $this->activeContentLocale();

                $headerLayout = VisualLayout::forTarget($themeCode, VisualLayout::TYPE_HEADER, 'header', $locale);
                if (($headerLayout && $headerLayout->status) || ($isAuthorizedEditor && $editorTargetType === VisualLayout::TYPE_HEADER)) {
                    View::prependNamespace($themeCode, $extensionRoot.'/resources/overrides/header');
                }

                $footerLayout = VisualLayout::forTarget($themeCode, VisualLayout::TYPE_FOOTER, 'footer', $locale);
                if (($footerLayout && $footerLayout->status) || ($isAuthorizedEditor && $editorTargetType === VisualLayout::TYPE_FOOTER)) {
                    View::prependNamespace($themeCode, $extensionRoot.'/resources/overrides/footer');
                }
            } catch (Throwable) {
                // Keep storefront resilient
            }
        });

        Event::listen('router.beforeRoute', function ($url) {
            if (Igniter::runningInAdmin()) {
                return null;
            }

            try {
                if (!Igniter::hasDatabase() || !Schema::hasTable('visual_builder_layouts')) {
                    return null;
                }

                $cleanSlug = trim((string) $url, '/');
                if ($cleanSlug === '') {
                    return null;
                }

                $themeCode = resolve(ThemeBridge::class)->getActiveThemeCode();
                $isEditor = $this->isEditorRequest();
                $isPreview = $this->isAuthorizedAdmin() && request()->query('vb_preview') === '1';
                $locale = $this->activeContentLocale();

                $query = VisualLayout::query()
                    ->where('target_type', VisualLayout::TYPE_CUSTOM_PAGE)
                    ->whereIn('theme_code', [$themeCode, '*'])
                    ->whereIn('locale', array_values(array_unique([$locale, '*'])))
                    ->where('slug', $cleanSlug);

                if (!$isEditor && !$isPreview) {
                    $query->where('status', true);
                }

                $custom = $query
                    ->orderByRaw('CASE WHEN theme_code = ? THEN 0 ELSE 1 END', [$themeCode])
                    ->orderByRaw('CASE WHEN locale = ? THEN 0 ELSE 1 END', [$locale])
                    ->first();

                if (!$custom) {
                    return null;
                }

                $theme = resolve(ThemeBridge::class)->getActiveTheme();
                if (!$theme) {
                    return null;
                }

                $page = PageTemplate::on($theme->getName())->newFromFinder([
                    'fileName' => 'vb-'.$custom->target_code,
                    'mTime' => $custom->updated_at?->timestamp ?? time(),
                    'content' => '',
                    'markup' => '',
                    'code' => null,
                ]);
                $page->permalink = '/'.$cleanSlug;
                $settings = $page->settings;
                $settings['id'] = 'vb-'.str_replace('/', '-', $cleanSlug);
                $settings['title'] = $custom->title;
                $settings['layout'] = 'default';
                $settings['description'] = $custom->meta_json['description'] ?? '';
                $page->settings = $settings;
                $page['vbCustomLayoutId'] = $custom->layout_id;

                return $page;
            } catch (Throwable) {
                return null;
            }
        });

        Event::listen('main.page.beforeRenderPage', function ($controller, $page) {
            if (Igniter::runningInAdmin()) {
                return null;
            }

            try {
                if (!Igniter::hasDatabase() || !Schema::hasTable('visual_builder_layouts')) {
                    return null;
                }

                $renderer = resolve(LayoutRenderer::class);
                $themeCode = resolve(ThemeBridge::class)->getActiveThemeCode();
                $isEditor = $this->isEditorRequest();
                $isPreview = $this->isAuthorizedAdmin() && request()->query('vb_preview') === '1';
                $editorType = (string) request()->query('vb_type', '');
                $editorCode = (string) request()->query('vb_code', '');
                $locale = $this->activeContentLocale();

                if ($isEditor && ($uiLang = request()->query('vb_ui_lang'))) {
                    app()->setLocale(LangHelper::resolveUiLocale((string) $uiLang));
                }

                if (isset($page['vbCustomLayoutId'])) {
                    $custom = VisualLayout::find($page['vbCustomLayoutId']);
                    if (!$custom) {
                        return null;
                    }
                    $isEditingCustom = $isEditor && $editorType === VisualLayout::TYPE_CUSTOM_PAGE && $editorCode === $custom->target_code;

                    return $renderer->renderPageLayout($custom, $isPreview || $isEditingCustom, $isEditingCustom);
                }

                if (!$page || !method_exists($page, 'getBaseFileName')) {
                    return null;
                }

                $pageCode = str_replace('/', '.', (string) $page->getBaseFileName());
                $isEditingThisPage = $isEditor && $editorType === VisualLayout::TYPE_PAGE && $editorCode === $pageCode;

                $layout = $isEditingThisPage && request()->query('vb_locale')
                    ? (VisualLayout::exactTarget($themeCode, $locale, VisualLayout::TYPE_PAGE, $pageCode)
                        ?: VisualLayout::forTarget($themeCode, VisualLayout::TYPE_PAGE, $pageCode, $locale))
                    : VisualLayout::forTarget($themeCode, VisualLayout::TYPE_PAGE, $pageCode, $locale);

                if ($isEditingThisPage) {
                    if ($layout) {
                        return $renderer->renderPageLayout($layout, true, true);
                    }

                    return $renderer->renderEmptyEditorCanvas(VisualLayout::TYPE_PAGE, $pageCode);
                }

                if ($layout && ($layout->status || $isPreview)) {
                    return $renderer->renderPageLayout($layout, $isPreview, false);
                }

                return null;
            } catch (Throwable) {
                return null;
            }
        });

        Event::listen('main.controller.beforeResponse', function ($controller, $url, $page, $output) {
            if (!is_string($output) || Igniter::runningInAdmin() || !str_contains($output, '</head>')) {
                return null;
            }

            try {
                if (!Igniter::hasDatabase() || !Schema::hasTable('visual_builder_layouts')) {
                    return null;
                }

                $renderer = resolve(LayoutRenderer::class);
                $themeCode = resolve(ThemeBridge::class)->getActiveThemeCode();
                $isEditor = $this->isEditorRequest();
                $isPreview = $this->isAuthorizedAdmin() && request()->query('vb_preview') === '1';
                $editorType = (string) request()->query('vb_type', '');
                $editorCode = (string) request()->query('vb_code', '');
                $locale = $this->activeContentLocale();

                if ($isEditor && ($uiLang = request()->query('vb_ui_lang'))) {
                    app()->setLocale(LangHelper::resolveUiLocale((string) $uiLang));
                }

                $hasVbMarkup = str_contains($output, 'data-vb-canvas="1"') || str_contains($output, 'vb-slot');
                $globalHead = $renderer->compileGlobalHeadHtml($themeCode, $isPreview || ($isEditor && $editorType === VisualLayout::TYPE_GLOBAL_STYLES), $locale);

                $headInject = '';
                if ($hasVbMarkup || $globalHead !== '' || $isEditor) {
                    $runtimeCssUrl = url('rossinipaolo/visualbuilder/assets/runtime.css?v=1.3.0');
                    $headInject .= '<link rel="stylesheet" href="'.e($runtimeCssUrl).'">'."\n";
                }
                if ($globalHead !== '') {
                    $headInject .= $globalHead."\n";
                }

                if ($isEditor) {
                    $overlayCssUrl = url('rossinipaolo/visualbuilder/assets/editor-overlay.css?v=1.3.0');
                    $headInject .= '<link rel="stylesheet" href="'.e($overlayCssUrl).'">'."\n";
                }

                if ($headInject !== '') {
                    $output = $this->injectBeforeTag($output, '</head>', $headInject);
                }

                $bodyInject = '';
                if ($hasVbMarkup || $isEditor) {
                    $runtimeJsUrl = url('rossinipaolo/visualbuilder/assets/runtime.js?v=1.3.0');
                    $bodyInject .= '<script>window.__VB_RUNTIME_I18N='.json_encode(['copied' => LangHelper::t('runtime.copied')]).';</script>'."\n";
                    $bodyInject .= '<script src="'.e($runtimeJsUrl).'" defer></script>'."\n";
                }

                if ($isEditor) {
                    $ctx = [
                        'targetType' => $editorType ?: 'page',
                        'targetCode' => $editorCode ?: 'home',
                        'i18n' => LangHelper::array('studio.js'),
                    ];
                    $overlayJsUrl = url('rossinipaolo/visualbuilder/assets/editor-overlay.js?v=1.3.0');
                    $bodyInject .= '<script>window.__VB_EDITOR_CTX='.json_encode($ctx, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).';</script>'."\n";
                    $bodyInject .= '<script src="'.e($overlayJsUrl).'" defer></script>'."\n";
                } elseif ($this->isAuthorizedAdmin() && !request()->ajax()) {
                    $targetType = isset($page['vbCustomLayoutId']) ? 'custom_page' : 'page';
                    $targetCode = isset($page['vbCustomLayoutId'])
                        ? (VisualLayout::find($page['vbCustomLayoutId'])?->target_code ?? 'home')
                        : ($page && method_exists($page, 'getBaseFileName') ? str_replace('/', '.', (string) $page->getBaseFileName()) : 'home');

                    $studioUrl = admin_url('rossinipaolo/visualbuilder/studio?type='.urlencode($targetType).'&code='.urlencode($targetCode));
                    $bodyInject .= '<a href="'.e($studioUrl).'" id="vb-floating-edit-btn" style="position:fixed;right:18px;bottom:18px;z-index:99999;display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:999px;background:#6C3BF5;color:#fff;font:600 13px/1 Inter,system-ui,sans-serif;text-decoration:none;box-shadow:0 10px 28px rgba(108,59,245,.38);"><i class="fa fa-magic"></i><span>'.e(LangHelper::t('runtime.floating_btn')).'</span></a>'."\n";
                }

                if ($bodyInject !== '') {
                    $output = $this->injectBeforeTag($output, '</body>', $bodyInject);
                }

                return $output;
            } catch (Throwable) {
                return null;
            }
        });
    }

    private function activeContentLocale(): string
    {
        if ($this->isEditorRequest() || ($this->isAuthorizedAdmin() && request()->query('vb_preview') === '1')) {
            $reqLoc = (string) request()->query('vb_locale', '');
            if ($reqLoc !== '') {
                return $reqLoc;
            }
        }

        return (string) app()->getLocale();
    }

    private function injectBeforeTag(string $html, string $tag, string $snippet): string
    {
        $pos = strripos($html, $tag);
        if ($pos === false) {
            return $html;
        }

        return substr($html, 0, $pos).$snippet.substr($html, $pos);
    }

    private function isAuthorizedAdmin(): bool
    {
        try {
            return AdminAuth::isLogged()
                && (bool) AdminAuth::getUser()?->hasPermission('RossiniPaolo.VisualBuilder.Manage', false);
        } catch (Throwable) {
            return false;
        }
    }

    private function isEditorRequest(): bool
    {
        return request()->query('vb_editor') === '1' && $this->isAuthorizedAdmin();
    }
}
