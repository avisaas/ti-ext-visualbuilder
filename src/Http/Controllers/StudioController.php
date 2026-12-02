<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Http\Controllers;

use Igniter\User\Facades\AdminAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use RossiniPaolo\VisualBuilder\Models\VisualLayout;
use RossiniPaolo\VisualBuilder\Models\VisualRevision;
use RossiniPaolo\VisualBuilder\Services\HtmlSanitizer;
use RossiniPaolo\VisualBuilder\Services\LangHelper;
use RossiniPaolo\VisualBuilder\Services\LayoutRenderer;
use RossiniPaolo\VisualBuilder\Services\StyleCompiler;
use RossiniPaolo\VisualBuilder\Services\TemplateLibrary;
use RossiniPaolo\VisualBuilder\Services\ThemeBridge;
use RossiniPaolo\VisualBuilder\Services\WidgetCatalog;

class StudioController extends Controller
{
    public function __construct(
        private readonly ThemeBridge $themeBridge,
        private readonly LayoutRenderer $layoutRenderer,
        private readonly StyleCompiler $styleCompiler,
    ) {}

    public function index(Request $request)
    {
        $this->authorizeAdmin();
        $uiLocale = $this->applyUiLocale($request);

        $targetType = $this->sanitizeType((string) $request->query('type', VisualLayout::TYPE_PAGE));
        $targetCode = $this->sanitizeCode((string) $request->query('code', 'home'));
        $contentLocale = $this->sanitizeLocale((string) $request->query('locale', '*'));
        $themeCode = $this->themeBridge->getActiveThemeCode();

        $layout = $this->findOrVirtualLayout($themeCode, $contentLocale, $targetType, $targetCode);
        $previewBase = $this->themeBridge->getPagePreviewUrl($targetType, $targetCode, $layout['slug'] ?? null);
        $separator = str_contains($previewBase, '?') ? '&' : '?';
        $iframeUrl = $previewBase.$separator.'vb_editor=1&vb_type='.urlencode($targetType)
            .'&vb_code='.urlencode($targetCode)
            .'&vb_locale='.urlencode($contentLocale)
            .'&vb_ui_lang='.urlencode($uiLocale);

        $customPages = VisualLayout::query()
            ->where('target_type', VisualLayout::TYPE_CUSTOM_PAGE)
            ->whereIn('theme_code', [$themeCode, '*'])
            ->get(['target_code', 'title', 'slug', 'status'])
            ->unique('target_code')
            ->values()
            ->toArray();

        $response = response()->view('rossinipaolo.visualbuilder::studio.index', [
            'uiLocale' => $uiLocale,
            'uiLocales' => LangHelper::supportedUiLocales(),
            'contentLocale' => $contentLocale,
            'contentLocales' => $this->themeBridge->getAvailableLocales(),
            'themeCode' => $themeCode,
            'targetType' => $targetType,
            'targetCode' => $targetCode,
            'iframeUrl' => $iframeUrl,
            'adminBackUrl' => admin_url('rossinipaolo/visualbuilder/layouts'),
            'apiBase' => admin_url('rossinipaolo/visualbuilder/api'),
            'assetBase' => url('rossinipaolo/visualbuilder/assets'),
            'themePages' => $this->themeBridge->getThemePages(),
            'customPages' => $customPages,
            'catalog' => WidgetCatalog::catalogForClient(),
            'templates' => TemplateLibrary::all(),
            'templateCategories' => TemplateLibrary::categories(),
            'i18n' => array_merge(LangHelper::array('studio'), LangHelper::array('studio.js')),
            'initialState' => $this->buildStatePayload($themeCode, $contentLocale, $targetType, $targetCode, $uiLocale),
        ]);

        if ($request->has('ui_lang')) {
            $response->cookie('vb_ui_lang', $uiLocale, 60 * 24 * 365);
        }

        return $response;
    }

    public function state(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $uiLocale = $this->applyUiLocale($request);

        $targetType = $this->sanitizeType((string) $request->query('type', VisualLayout::TYPE_PAGE));
        $targetCode = $this->sanitizeCode((string) $request->query('code', 'home'));
        $contentLocale = $this->sanitizeLocale((string) $request->query('locale', '*'));
        $themeCode = $this->themeBridge->getActiveThemeCode();

        return response()->json($this->buildStatePayload($themeCode, $contentLocale, $targetType, $targetCode, $uiLocale));
    }

    public function save(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $this->applyUiLocale($request);

        $targetType = $this->sanitizeType((string) $request->input('type', VisualLayout::TYPE_PAGE));
        $targetCode = $this->sanitizeCode((string) $request->input('code', 'home'));
        $contentLocale = $this->sanitizeLocale((string) $request->input('locale', '*'));
        $mode = (string) $request->input('mode', 'draft');
        $themeCode = $this->themeBridge->getActiveThemeCode();
        $userId = AdminAuth::getId();

        if ($targetType === VisualLayout::TYPE_GLOBAL_STYLES) {
            $globalStyles = $request->input('global_styles', []);
            if (!is_array($globalStyles)) {
                return response()->json(['error' => 'Invalid global styles payload'], 422);
            }

            $record = VisualLayout::firstOrNew([
                'theme_code' => $themeCode,
                'locale' => $contentLocale,
                'target_type' => VisualLayout::TYPE_GLOBAL_STYLES,
                'target_code' => 'global_styles',
            ]);
            $record->title = LangHelper::t('runtime.title_global_styles');
            $record->draft_json = $globalStyles;
            if ($mode === 'publish') {
                $record->content_json = $globalStyles;
                $record->status = (bool) $request->input('status', true);
            }
            $record->updated_by = $userId;
            $record->save();

            return response()->json([
                'ok' => true,
                'status' => $record->status,
                'globalHeadHtml' => $this->styleCompiler->compileGlobalHead($globalStyles),
            ]);
        }

        $payload = $request->input('payload', ['version' => 1, 'sections' => []]);
        if (!is_array($payload) || !isset($payload['sections']) || !is_array($payload['sections'])) {
            return response()->json(['error' => 'Invalid layout JSON payload'], 422);
        }

        $customCss = HtmlSanitizer::sanitizeCustomCss((string) $request->input('custom_css', ''));
        $title = trim((string) $request->input('title', '')) ?: $this->resolveDefaultTitle($targetType, $targetCode);

        $record = VisualLayout::firstOrNew([
            'theme_code' => $themeCode,
            'locale' => $contentLocale,
            'target_type' => $targetType,
            'target_code' => $targetCode,
        ]);

        if (!$record->exists && $targetType === VisualLayout::TYPE_CUSTOM_PAGE) {
            $record->slug = Str::slug($targetCode);
        }

        $record->title = $title;
        $record->draft_json = $payload;
        $record->custom_css = $customCss;
        $record->updated_by = $userId;

        if ($mode === 'publish') {
            $record->content_json = $payload;
            $record->status = (bool) $request->input('status', true);
            $record->save();

            VisualRevision::create([
                'layout_id' => $record->layout_id,
                'snapshot_json' => $payload,
                'custom_css' => $customCss,
                'note' => trim((string) $request->input('note', LangHelper::t('studio.btn_publish'))) ?: LangHelper::t('studio.btn_publish'),
                'created_by' => $userId,
                'created_at' => now(),
            ]);
        } else {
            $record->save();
        }

        if (is_array($gs = $request->input('global_styles'))) {
            $gsRecord = VisualLayout::firstOrNew([
                'theme_code' => $themeCode,
                'locale' => '*',
                'target_type' => VisualLayout::TYPE_GLOBAL_STYLES,
                'target_code' => 'global_styles',
            ]);
            $gsRecord->title = LangHelper::t('runtime.title_global_styles');
            $gsRecord->draft_json = $gs;
            if ($mode === 'publish') {
                $gsRecord->content_json = $gs;
                if (!$gsRecord->exists || $request->has('global_styles_active')) {
                    $gsRecord->status = (bool) $request->input('global_styles_active', true);
                }
            }
            $gsRecord->updated_by = $userId;
            $gsRecord->save();
        }

        return response()->json([
            'ok' => true,
            'mode' => $mode,
            'status' => $record->status,
            'layout_id' => $record->layout_id,
            'revisions' => $record->revisions()->limit(15)->get()->map(fn ($r) => [
                'revision_id' => $r->revision_id,
                'note' => $r->note,
                'created_at' => $r->created_at?->format('Y-m-d H:i'),
            ]),
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $this->applyUiLocale($request);

        $targetType = $this->sanitizeType((string) $request->input('type', VisualLayout::TYPE_PAGE));
        $targetCode = $this->sanitizeCode((string) $request->input('code', 'home'));
        $contentLocale = $this->sanitizeLocale((string) $request->input('locale', '*'));
        $themeCode = $this->themeBridge->getActiveThemeCode();
        $status = (bool) $request->input('status', false);

        $record = VisualLayout::firstOrNew([
            'theme_code' => $themeCode,
            'locale' => $contentLocale,
            'target_type' => $targetType,
            'target_code' => $targetCode,
        ]);

        if (!$record->exists) {
            $record->title = $this->resolveDefaultTitle($targetType, $targetCode);
            $record->content_json = ['version' => 1, 'sections' => []];
            $record->draft_json = ['version' => 1, 'sections' => []];
        }

        $record->status = $status;
        $record->updated_by = AdminAuth::getId();
        $record->save();

        return response()->json(['ok' => true, 'status' => $record->status]);
    }

    public function createPage(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $this->applyUiLocale($request);

        $title = trim((string) $request->input('title', LangHelper::t('runtime.default_new_page')));
        $rawSlug = trim((string) $request->input('slug', ''));
        $slug = Str::slug($rawSlug !== '' ? $rawSlug : $title);
        if ($slug === '') {
            $slug = 'page-'.substr(md5((string) microtime(true)), 0, 6);
        }

        $contentLocale = $this->sanitizeLocale((string) $request->input('locale', '*'));
        $themeCode = $this->themeBridge->getActiveThemeCode();
        $exists = VisualLayout::query()
            ->where('theme_code', $themeCode)
            ->where('locale', $contentLocale)
            ->where('target_type', VisualLayout::TYPE_CUSTOM_PAGE)
            ->where(function ($q) use ($slug): void {
                $q->where('slug', $slug)->orWhere('target_code', $slug);
            })
            ->exists();

        if ($exists) {
            return response()->json(['error' => LangHelper::t('runtime.err_slug_exists', ['slug' => $slug])], 422);
        }

        $templateId = (string) $request->input('template_id', '');
        $payload = ['version' => 1, 'sections' => []];
        if ($templateId !== '') {
            foreach (TemplateLibrary::all() as $tpl) {
                if ($tpl['id'] === $templateId) {
                    $payload = $tpl['payload'];
                    break;
                }
            }
        }

        $record = VisualLayout::create([
            'theme_code' => $themeCode,
            'locale' => $contentLocale,
            'target_type' => VisualLayout::TYPE_CUSTOM_PAGE,
            'target_code' => $slug,
            'title' => $title,
            'slug' => $slug,
            'status' => true,
            'content_json' => $payload,
            'draft_json' => $payload,
            'updated_by' => AdminAuth::getId(),
        ]);

        return response()->json([
            'ok' => true,
            'page' => $record,
            'studioUrl' => admin_url('rossinipaolo/visualbuilder/studio?type=custom_page&code='.urlencode($slug).'&locale='.urlencode($contentLocale)),
            'publicUrl' => url($slug),
        ]);
    }

    public function deletePage(Request $request): JsonResponse
    {
        $this->authorizeAdmin();

        $targetType = $this->sanitizeType((string) $request->input('type', VisualLayout::TYPE_CUSTOM_PAGE));
        $targetCode = $this->sanitizeCode((string) $request->input('code', ''));
        $contentLocale = $this->sanitizeLocale((string) $request->input('locale', '*'));
        $themeCode = $this->themeBridge->getActiveThemeCode();

        $query = VisualLayout::query()
            ->where('theme_code', $themeCode)
            ->where('target_type', $targetType)
            ->where('target_code', $targetCode);

        if ($request->has('locale')) {
            $query->where('locale', $contentLocale);
        }

        foreach ($query->get() as $record) {
            VisualRevision::where('layout_id', $record->layout_id)->delete();
            $record->delete();
        }

        return response()->json(['ok' => true]);
    }

    public function restoreRevision(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $this->applyUiLocale($request);

        $revisionId = (int) $request->input('revision_id', 0);
        $revision = VisualRevision::find($revisionId);
        if (!$revision || !$revision->layout) {
            return response()->json(['error' => LangHelper::t('runtime.err_revision_missing')], 404);
        }

        $layout = $revision->layout;
        $layout->draft_json = $revision->snapshot_json;
        $layout->custom_css = $revision->custom_css;
        $layout->save();

        return response()->json([
            'ok' => true,
            'payload' => $revision->snapshot_json,
            'custom_css' => (string) ($revision->custom_css ?? ''),
        ]);
    }

    public function renderWidget(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $this->applyUiLocale($request);

        $nodeType = (string) $request->input('node_type', 'widget');
        $node = $request->input('node', []);
        if (!is_array($node)) {
            return response()->json(['error' => 'Invalid node'], 422);
        }

        if ($nodeType === 'canvas') {
            $html = $this->layoutRenderer->renderPayload(
                $node,
                HtmlSanitizer::sanitizeCustomCss((string) $request->input('custom_css', '')),
                (string) $request->input('target_type', 'page'),
                (string) $request->input('target_code', 'home'),
                true
            );

            return response()->json(['ok' => true, 'html' => $html]);
        }

        if ($nodeType === 'section') {
            $html = $this->layoutRenderer->renderSection($node, true);
            $css = $this->styleCompiler->compileLayoutCss(['sections' => [$node]]);

            return response()->json(['ok' => true, 'html' => $html, 'css' => $css]);
        }

        $html = $this->layoutRenderer->renderWidget($node, true);
        $fakePayload = ['sections' => [['id' => 'tmp_sec', 'columns' => [['id' => 'tmp_col', 'widgets' => [$node]]]]]];
        $css = $this->styleCompiler->compileLayoutCss($fakePayload);

        return response()->json(['ok' => true, 'html' => $html, 'css' => $css]);
    }

    private function buildStatePayload(string $themeCode, string $contentLocale, string $targetType, string $targetCode, string $uiLocale): array
    {
        $layout = $this->findOrVirtualLayout($themeCode, $contentLocale, $targetType, $targetCode);
        $gsRecord = VisualLayout::forTarget($themeCode, VisualLayout::TYPE_GLOBAL_STYLES, 'global_styles', $contentLocale);
        $globalStyles = $gsRecord?->activePayload(true) ?? WidgetCatalog::defaultGlobalStyles();

        $previewBase = $this->themeBridge->getPagePreviewUrl($targetType, $targetCode, $layout['slug'] ?? null);
        $sep = str_contains($previewBase, '?') ? '&' : '?';

        return [
            'themeCode' => $themeCode,
            'locale' => $contentLocale,
            'targetType' => $targetType,
            'targetCode' => $targetCode,
            'title' => $layout['title'],
            'slug' => $layout['slug'],
            'status' => (bool) $layout['status'],
            'payload' => $layout['payload'],
            'custom_css' => $layout['custom_css'],
            'global_styles' => $globalStyles,
            'global_styles_active' => $gsRecord ? (bool) $gsRecord->status : false,
            'revisions' => $layout['revisions'],
            'iframeUrl' => $previewBase.$sep.'vb_editor=1&vb_type='.urlencode($targetType)
                .'&vb_code='.urlencode($targetCode)
                .'&vb_locale='.urlencode($contentLocale)
                .'&vb_ui_lang='.urlencode($uiLocale),
            'publicUrl' => $previewBase,
        ];
    }

    private function findOrVirtualLayout(string $themeCode, string $contentLocale, string $targetType, string $targetCode): array
    {
        $record = VisualLayout::exactTarget($themeCode, $contentLocale, $targetType, $targetCode);
        if (!$record && $contentLocale === '*') {
            $record = VisualLayout::forTarget($themeCode, $targetType, $targetCode, '*');
        }

        if (!$record) {
            return [
                'layout_id' => null,
                'title' => $this->resolveDefaultTitle($targetType, $targetCode),
                'slug' => $targetType === VisualLayout::TYPE_CUSTOM_PAGE ? $targetCode : null,
                'status' => false,
                'payload' => ['version' => 1, 'sections' => []],
                'custom_css' => '',
                'revisions' => [],
            ];
        }

        return [
            'layout_id' => $record->layout_id,
            'title' => $record->title,
            'slug' => $record->slug,
            'status' => $record->status,
            'payload' => $record->activePayload(true) ?? ['version' => 1, 'sections' => []],
            'custom_css' => (string) ($record->custom_css ?? ''),
            'revisions' => $record->revisions()->limit(15)->get()->map(fn ($r) => [
                'revision_id' => $r->revision_id,
                'note' => $r->note,
                'created_at' => $r->created_at?->format('Y-m-d H:i'),
            ])->toArray(),
        ];
    }

    private function resolveDefaultTitle(string $type, string $code): string
    {
        if ($type === VisualLayout::TYPE_HEADER) return LangHelper::t('runtime.title_header');
        if ($type === VisualLayout::TYPE_FOOTER) return LangHelper::t('runtime.title_footer');
        if ($type === VisualLayout::TYPE_GLOBAL_STYLES) return LangHelper::t('runtime.title_global_styles');

        foreach ($this->themeBridge->getThemePages() as $page) {
            if ($page['code'] === $code) {
                return $page['title'];
            }
        }

        return ucfirst(str_replace(['.', '-', '_'], ' ', $code));
    }

    private function applyUiLocale(Request $request): string
    {
        $uiLocale = LangHelper::resolveUiLocale($request->query('ui_lang') ?: $request->input('ui_lang'));
        app()->setLocale($uiLocale);

        return $uiLocale;
    }

    private function sanitizeLocale(string $locale): string
    {
        if ($locale === '*' || $locale === '') {
            return '*';
        }

        $clean = preg_replace('/[^A-Za-z0-9_-]/', '', $locale) ?? '*';

        return $clean !== '' ? substr($clean, 0, 16) : '*';
    }

    private function sanitizeType(string $type): string
    {
        $allowed = [
            VisualLayout::TYPE_PAGE,
            VisualLayout::TYPE_CUSTOM_PAGE,
            VisualLayout::TYPE_HEADER,
            VisualLayout::TYPE_FOOTER,
            VisualLayout::TYPE_GLOBAL_STYLES,
        ];

        return in_array($type, $allowed, true) ? $type : VisualLayout::TYPE_PAGE;
    }

    private function sanitizeCode(string $code): string
    {
        $clean = preg_replace('/[^A-Za-z0-9._-]/', '', $code) ?? 'home';

        return $clean !== '' ? $clean : 'home';
    }

    private function authorizeAdmin(): void
    {
        abort_unless(
            AdminAuth::isLogged() && AdminAuth::getUser()?->hasPermission('RossiniPaolo.VisualBuilder.Manage', false),
            403
        );
    }
}
