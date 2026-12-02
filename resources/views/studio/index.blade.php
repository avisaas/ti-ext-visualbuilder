@php
    $t = fn (string $k, array $r = []): string => \RossiniPaolo\VisualBuilder\Services\LangHelper::t($k, $r);
@endphp
<!DOCTYPE html>
<html lang="{{ $uiLocale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $t('studio.page_title') }} — {{ $initialState['title'] ?? 'Editor' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ $assetBase }}/studio.css?v=1.2.1">
</head>
<body class="vb-studio-body">
    <div id="vbStudio" class="vb-studio">
        {{-- Top Toolbar --}}
        <header class="vb-topbar">
            <div class="vb-topbar-left">
                <a href="{{ $adminBackUrl }}" class="vb-icon-btn" title="{{ $t('studio.back_to_admin') }}">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <div class="vb-brand">
                    <span class="vb-brand-badge"><i class="fa fa-magic"></i></span>
                    <span>Visual Builder</span>
                </div>
                <select id="vbTargetSelect" class="vb-target-select" title="{{ $t('studio.switch_page_title') }}">
                    <optgroup label="{{ $t('studio.group_theme_parts') }}">
                        <option value="global_styles:global_styles" {{ $targetType === 'global_styles' ? 'selected' : '' }}>{{ $t('studio.opt_global_styles') }}</option>
                        <option value="header:header" {{ $targetType === 'header' ? 'selected' : '' }}>{{ $t('studio.opt_header') }}</option>
                        <option value="footer:footer" {{ $targetType === 'footer' ? 'selected' : '' }}>{{ $t('studio.opt_footer') }}</option>
                    </optgroup>
                    <optgroup label="{{ $t('studio.group_theme_pages') }} ({{ $themeCode }})">
                        @foreach($themePages as $tp)
                            <option value="page:{{ $tp['code'] }}" {{ $targetType === 'page' && $targetCode === $tp['code'] ? 'selected' : '' }}>
                                {{ $tp['title'] }} ({{ $tp['code'] }})
                            </option>
                        @endforeach
                    </optgroup>
                    @if(count($customPages))
                        <optgroup label="{{ $t('studio.group_custom_pages') }}">
                            @foreach($customPages as $cp)
                                <option value="custom_page:{{ $cp['target_code'] }}" {{ $targetType === 'custom_page' && $targetCode === $cp['target_code'] ? 'selected' : '' }}>
                                    {{ $cp['title'] }} (/{{ $cp['slug'] }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
                <select id="vbLocaleSelect" class="vb-target-select is-compact" title="{{ $t('studio.switch_locale_title') }}">
                    @foreach($contentLocales as $loc)
                        <option value="{{ $loc['code'] }}" {{ $contentLocale === $loc['code'] ? 'selected' : '' }}>
                            {{ $loc['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="vb-topbar-center">
                <div class="vb-btn-group">
                    <button type="button" id="vbUndoBtn" class="vb-icon-btn" title="{{ $t('studio.undo') }}"><i class="fa fa-undo"></i></button>
                    <button type="button" id="vbRedoBtn" class="vb-icon-btn" title="{{ $t('studio.redo') }}"><i class="fa fa-redo"></i></button>
                </div>
                <div class="vb-btn-group" id="vbViewportGroup">
                    <button type="button" class="vb-icon-btn is-active" data-device="desktop" title="{{ $t('studio.view_desktop') }}"><i class="fa fa-desktop"></i></button>
                    <button type="button" class="vb-icon-btn" data-device="tablet" title="{{ $t('studio.view_tablet') }}"><i class="fa fa-tablet-alt"></i></button>
                    <button type="button" class="vb-icon-btn" data-device="mobile" title="{{ $t('studio.view_mobile') }}"><i class="fa fa-mobile-alt"></i></button>
                </div>
                <button type="button" id="vbTemplatesBtn" class="vb-tool-btn"><i class="fa fa-layer-group"></i> {{ $t('studio.btn_templates') }}</button>
                <button type="button" id="vbRevisionsBtn" class="vb-tool-btn"><i class="fa fa-history"></i> {{ $t('studio.btn_revisions') }}</button>
                <button type="button" id="vbJsonBtn" class="vb-tool-btn"><i class="fa fa-code"></i> {{ $t('studio.btn_json') }}</button>
            </div>

            <div class="vb-topbar-right">
                <select id="vbUiLangSelect" class="vb-target-select is-compact" title="{{ $t('studio.ui_lang_title') }}">
                    @foreach($uiLocales as $lCode => $lName)
                        <option value="{{ $lCode }}" {{ $uiLocale === $lCode ? 'selected' : '' }}>
                            {{ strtoupper($lCode) }} · {{ $lName }}
                        </option>
                    @endforeach
                </select>
                <label class="vb-live-toggle" title="{{ $t('studio.live_toggle_title') }}">
                    <input type="checkbox" id="vbLiveStatus" {{ !empty($initialState['status']) ? 'checked' : '' }}>
                    <span>{{ $t('studio.live_active') }}</span>
                </label>
                @php
                    $pvSep = str_contains($initialState['publicUrl'], '?') ? '&' : '?';
                @endphp
                <a href="{{ $initialState['publicUrl'].$pvSep.'vb_preview=1&vb_locale='.urlencode($contentLocale) }}" target="_blank" id="vbPreviewLink" class="vb-tool-btn" title="{{ $t('studio.btn_preview_title') }}">
                    <i class="fa fa-eye"></i> {{ $t('studio.btn_preview') }}
                </a>
                <button type="button" id="vbSaveDraftBtn" class="vb-btn-secondary">{{ $t('studio.btn_save_draft') }}</button>
                <button type="button" id="vbPublishBtn" class="vb-btn-primary">
                    <i class="fa fa-rocket"></i> {{ $t('studio.btn_publish') }}
                </button>
            </div>
        </header>

        <div class="vb-workspace">
            {{-- Left Elementor-style Sidebar --}}
            <aside class="vb-sidebar">
                <nav class="vb-sidebar-tabs">
                    <button type="button" class="vb-stab is-active" data-tab="elements"><i class="fa fa-th"></i><span>{{ $t('studio.tab_elements') }}</span></button>
                    <button type="button" class="vb-stab" data-tab="inspector"><i class="fa fa-sliders-h"></i><span>{{ $t('studio.tab_edit') }}</span></button>
                    <button type="button" class="vb-stab" data-tab="navigator"><i class="fa fa-sitemap"></i><span>{{ $t('studio.tab_navigator') }}</span></button>
                    <button type="button" class="vb-stab" data-tab="global"><i class="fa fa-palette"></i><span>{{ $t('studio.tab_global') }}</span></button>
                </nav>

                <div class="vb-sidebar-content">
                    {{-- Tab 1: Elements & Section Presets --}}
                    <div class="vb-panel is-active" data-panel="elements">
                        <div class="vb-search-box">
                            <i class="fa fa-search"></i>
                            <input type="search" id="vbWidgetSearch" placeholder="{{ $t('studio.search_widgets') }}">
                        </div>
                        <div class="vb-section-presets">
                            <div class="vb-panel-heading">
                                <span>{{ $t('studio.add_section') }}</span>
                            </div>
                            <div class="vb-preset-grid" id="vbSectionPresets"></div>
                        </div>
                        <div id="vbWidgetCategories"></div>
                    </div>

                    {{-- Tab 2: Contextual Inspector --}}
                    <div class="vb-panel" data-panel="inspector">
                        <div id="vbInspectorEmpty" class="vb-inspector-empty">
                            <i class="fa fa-mouse-pointer"></i>
                            <p>{!! $t('studio.inspector_empty') !!}</p>
                        </div>
                        <div id="vbInspectorActive" style="display:none">
                            <div class="vb-inspector-head">
                                <span id="vbInspectorTitle">{{ $t('studio.js.element') }}</span>
                                <div class="vb-inspector-head-actions">
                                    <button type="button" id="vbInspDup" title="{{ $t('studio.js.duplicate') }}"><i class="fa fa-copy"></i></button>
                                    <button type="button" id="vbInspDel" title="{{ $t('studio.js.delete') }}" class="is-danger"><i class="fa fa-trash"></i></button>
                                </div>
                            </div>
                            <div class="vb-subtabs" id="vbInspectorSubtabs">
                                <button type="button" class="is-active" data-subtab="content">{{ $t('studio.subtab_content') }}</button>
                                <button type="button" data-subtab="style">{{ $t('studio.subtab_style') }}</button>
                                <button type="button" data-subtab="advanced">{{ $t('studio.subtab_advanced') }}</button>
                            </div>
                            <div id="vbInspectorBody" class="vb-inspector-body"></div>
                        </div>
                    </div>

                    {{-- Tab 3: Navigator Tree --}}
                    <div class="vb-panel" data-panel="navigator">
                        <div class="vb-panel-heading">
                            <span>{{ $t('studio.structure_tree') }}</span>
                            <button type="button" id="vbNavAddSection" class="vb-mini-btn">{{ $t('studio.btn_add_section_mini') }}</button>
                        </div>
                        <div id="vbNavigatorTree" class="vb-nav-tree"></div>
                    </div>

                    {{-- Tab 4: Global Styles --}}
                    <div class="vb-panel" data-panel="global">
                        <div id="vbGlobalStylesForm" class="vb-inspector-body"></div>
                    </div>
                </div>
            </aside>

            {{-- Right Live Canvas Iframe --}}
            <main class="vb-canvas-stage">
                <div class="vb-device-frame is-desktop" id="vbDeviceFrame">
                    <iframe id="vbPreviewFrame" src="{{ $iframeUrl }}"></iframe>
                </div>
            </main>
        </div>
    </div>

    {{-- Media Library Modal --}}
    <div class="vb-modal" id="vbMediaModal" aria-hidden="true">
        <div class="vb-modal-card vb-modal-lg">
            <div class="vb-modal-header">
                <h3>{{ $t('studio.media_title') }}</h3>
                <button type="button" class="vb-modal-close" data-close-modal="vbMediaModal">✕</button>
            </div>
            <div class="vb-modal-toolbar">
                <input type="search" id="vbMediaSearch" placeholder="{{ $t('studio.media_search') }}">
                <label class="vb-upload-btn">
                    <i class="fa fa-upload"></i> {{ $t('studio.media_upload') }}
                    <input type="file" id="vbMediaFile" accept="image/*" hidden>
                </label>
            </div>
            <div class="vb-modal-body vb-media-grid" id="vbMediaGrid"></div>
        </div>
    </div>

    {{-- Starter Templates Modal --}}
    <div class="vb-modal" id="vbTemplatesModal" aria-hidden="true">
        <div class="vb-modal-card vb-modal-lg">
            <div class="vb-modal-header">
                <h3>{{ $t('studio.templates_title') }}</h3>
                <button type="button" class="vb-modal-close" data-close-modal="vbTemplatesModal">✕</button>
            </div>
            <div class="vb-modal-toolbar vb-tpl-toolbar">
                <input type="search" id="vbTemplatesSearch" placeholder="{{ $t('studio.templates_search') }}">
                <span class="vb-tpl-count" id="vbTemplatesCount"></span>
            </div>
            <div class="vb-tpl-filters" id="vbTemplatesFilterBar"></div>
            <div class="vb-modal-body vb-tpl-scroll">
                <div class="vb-templates-grid" id="vbTemplatesGrid"></div>
            </div>
        </div>
    </div>

    {{-- Revisions Modal --}}
    <div class="vb-modal" id="vbRevisionsModal" aria-hidden="true">
        <div class="vb-modal-card">
            <div class="vb-modal-header">
                <h3>{{ $t('studio.revisions_title') }}</h3>
                <button type="button" class="vb-modal-close" data-close-modal="vbRevisionsModal">✕</button>
            </div>
            <div class="vb-modal-body" id="vbRevisionsList"></div>
        </div>
    </div>

    {{-- JSON Import / Export Modal --}}
    <div class="vb-modal" id="vbJsonModal" aria-hidden="true">
        <div class="vb-modal-card vb-modal-lg">
            <div class="vb-modal-header">
                <h3>{{ $t('studio.json_title') }}</h3>
                <button type="button" class="vb-modal-close" data-close-modal="vbJsonModal">✕</button>
            </div>
            <div class="vb-modal-body">
                <p class="vb-hint">{{ $t('studio.json_hint') }}</p>
                <textarea id="vbJsonTextarea" class="vb-json-area" rows="14"></textarea>
                <div class="vb-modal-actions">
                    <button type="button" id="vbCopyJsonBtn" class="vb-btn-secondary">{{ $t('studio.btn_copy_json') }}</button>
                    <button type="button" id="vbImportJsonBtn" class="vb-btn-primary">{{ $t('studio.btn_import_json') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div id="vbToast" class="vb-toast"></div>

    <script>
        window.__VB_STUDIO_BOOT = {
            studioBase: @json(admin_url('rossinipaolo/visualbuilder/studio')),
            apiBase: @json($apiBase),
            uiLocale: @json($uiLocale),
            i18n: @json($i18n),
            catalog: @json($catalog),
            templates: @json($templates),
            templateCategories: @json($templateCategories),
            state: @json($initialState),
        };
    </script>
    <script src="{{ $assetBase }}/studio.js?v=1.2.1"></script>
</body>
</html>
