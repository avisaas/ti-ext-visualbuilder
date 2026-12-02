<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

use RossiniPaolo\VisualBuilder\Models\VisualLayout;

class LayoutRenderer
{
    public function __construct(
        private readonly ThemeBridge $themeBridge,
        private readonly StyleCompiler $styleCompiler,
    ) {}

    public function getGlobalStyles(?string $themeCode = null, bool $preferDraft = false, ?string $locale = null): array
    {
        $themeCode ??= $this->themeBridge->getActiveThemeCode();
        $record = VisualLayout::forTarget($themeCode, VisualLayout::TYPE_GLOBAL_STYLES, 'global_styles', $locale);

        if ($record && ($record->status || $preferDraft)) {
            $payload = $record->activePayload($preferDraft);
            if (is_array($payload)) {
                return $payload;
            }
        }

        return WidgetCatalog::defaultGlobalStyles();
    }

    public function compileGlobalHeadHtml(?string $themeCode = null, bool $preferDraft = false, ?string $locale = null): string
    {
        $themeCode ??= $this->themeBridge->getActiveThemeCode();
        $record = VisualLayout::forTarget($themeCode, VisualLayout::TYPE_GLOBAL_STYLES, 'global_styles', $locale);

        if (!$record || (!$record->status && !$preferDraft)) {
            return '';
        }

        $payload = $record->activePayload($preferDraft);
        if (!is_array($payload)) {
            return '';
        }

        return $this->styleCompiler->compileGlobalHead($payload);
    }

    public function renderSlot(string $slotType, bool $isEditor = false, ?string $activeTargetType = null, ?string $locale = null): ?string
    {
        $themeCode = $this->themeBridge->getActiveThemeCode();
        $record = VisualLayout::forTarget($themeCode, $slotType, $slotType, $locale);
        $preferDraft = $isEditor && $activeTargetType === $slotType;

        if (!$record) {
            if ($preferDraft) {
                return $this->renderPayload(['version' => 1, 'sections' => []], '', $slotType, $slotType, true);
            }
            return null;
        }

        if (!$record->status && !$preferDraft) {
            return null;
        }

        $payload = $record->activePayload($preferDraft) ?? ['version' => 1, 'sections' => []];

        return $this->renderPayload($payload, (string) ($record->custom_css ?? ''), $slotType, $slotType, $preferDraft);
    }

    public function renderPageLayout(VisualLayout $record, bool $preferDraft = false, bool $editableCanvas = false): string
    {
        $payload = $record->activePayload($preferDraft) ?? ['version' => 1, 'sections' => []];

        return $this->renderPayload(
            $payload,
            (string) ($record->custom_css ?? ''),
            $record->target_type,
            $record->target_code,
            $editableCanvas
        );
    }

    public function renderEmptyEditorCanvas(string $targetType, string $targetCode): string
    {
        return $this->renderPayload(['version' => 1, 'sections' => []], '', $targetType, $targetCode, true);
    }

    public function renderPayload(array $payload, string $customCss = '', string $targetType = 'page', string $targetCode = 'home', bool $editableCanvas = false): string
    {
        $compiledCss = $this->styleCompiler->compileLayoutCss($payload);
        $extraCss = HtmlSanitizer::sanitizeCustomCss($customCss);
        $fullCss = trim($compiledCss."\n".$extraCss);

        $sectionsHtml = '';
        foreach (($payload['sections'] ?? []) as $section) {
            if (is_array($section)) {
                $sectionsHtml .= $this->renderSection($section, $editableCanvas);
            }
        }

        $fontLink = $this->compilePayloadFontsLink($payload);
        $styleTag = $fullCss !== '' ? '<style data-vb-scope="'.e($targetType.':'.$targetCode).'">'.$fullCss.'</style>' : '';
        $emptyHint = ($editableCanvas && trim($sectionsHtml) === '')
            ? '<div class="vb-empty-canvas"><div class="vb-empty-card"><strong>'.e(LangHelper::t('runtime.empty_title')).'</strong><p>'.e(LangHelper::t('runtime.empty_desc')).'</p><button type="button" class="vb-add-first-section" data-vb-action="add-section">'.e(LangHelper::t('runtime.empty_btn')).'</button></div></div>'
            : '';

        return $fontLink.$styleTag
            .'<div class="vb-canvas" data-vb-canvas="1" data-vb-target-type="'.e($targetType).'" data-vb-target-code="'.e($targetCode).'" data-vb-editable="'.($editableCanvas ? '1' : '0').'">'
            .$sectionsHtml
            .$emptyHint
            .'</div>';
    }

    private function compilePayloadFontsLink(array $payload): string
    {
        $fontsMap = WidgetCatalog::googleFonts();
        $presets = StyleCompiler::tiThemePresets();
        $used = [];
        foreach (($payload['sections'] ?? []) as $sec) {
            foreach (($sec['columns'] ?? []) as $col) {
                foreach (($col['widgets'] ?? []) as $w) {
                    $f = (string) ($w['style']['font_family'] ?? '');
                    if ($f === '' && !empty($w['style']['theme_preset'])) {
                        $f = (string) ($presets[$w['style']['theme_preset']]['font'] ?? '');
                    }
                    if ($f !== '' && $f !== 'System Default' && isset($fontsMap[$f])) {
                        $used[$f] = true;
                    }
                }
            }
        }
        if ($used === []) {
            return '';
        }
        $families = array_map(static fn (string $f): string => 'family='.urlencode($f).':ital,wght@0,400;0,500;0,600;0,700;1,400;1,500', array_keys($used));

        return '<link rel="stylesheet" href="'.e('https://fonts.googleapis.com/css2?'.implode('&', $families).'&display=swap').'">';
    }

    public function renderSection(array $section, bool $editableCanvas = false): string
    {
        $id = HtmlSanitizer::sanitizeId((string) ($section['id'] ?? 'sec_'.uniqid()));
        $layout = HtmlSanitizer::sanitizeId((string) ($section['layout'] ?? 'cols-1')) ?: 'cols-1';
        $adv = $section['advanced'] ?? [];
        $cssId = HtmlSanitizer::sanitizeId((string) ($adv['css_id'] ?? ''));
        $extraClass = HtmlSanitizer::sanitizeClassList((string) ($adv['css_class'] ?? ''));

        $columnsHtml = '';
        foreach (($section['columns'] ?? []) as $col) {
            if (is_array($col)) {
                $columnsHtml .= $this->renderColumn($col, $editableCanvas);
            }
        }

        return '<section id="vb-el-'.e($id).'" class="vb-section vb-layout-'.e($layout).' '.$extraClass.'" data-vb-id="'.e($id).'" data-vb-type="section" data-vb-layout="'.e($layout).'">'
            .($cssId ? '<span id="'.e($cssId).'"></span>' : '')
            .'<div class="vb-section-inner">'
            .$columnsHtml
            .'</div>'
            .'</section>';
    }

    public function renderColumn(array $col, bool $editableCanvas = false): string
    {
        $id = HtmlSanitizer::sanitizeId((string) ($col['id'] ?? 'col_'.uniqid()));
        $adv = $col['advanced'] ?? [];
        $extraClass = HtmlSanitizer::sanitizeClassList((string) ($adv['css_class'] ?? ''));

        $widgetsHtml = '';
        foreach (($col['widgets'] ?? []) as $widget) {
            if (is_array($widget)) {
                $widgetsHtml .= $this->renderWidget($widget, $editableCanvas);
            }
        }

        if ($editableCanvas && $widgetsHtml === '') {
            $widgetsHtml = '<div class="vb-col-drop-empty" data-vb-col-empty="1">'.e(LangHelper::t('runtime.col_drop_empty')).'</div>';
        }

        return '<div id="vb-el-'.e($id).'" class="vb-column '.$extraClass.'" data-vb-id="'.e($id).'" data-vb-type="column">'
            .$widgetsHtml
            .'</div>';
    }

    public function renderWidget(array $widget, bool $editableCanvas = false): string
    {
        $id = HtmlSanitizer::sanitizeId((string) ($widget['id'] ?? 'w_'.uniqid()));
        $type = (string) ($widget['type'] ?? 'text');
        $adv = $widget['advanced'] ?? [];
        $extraClass = HtmlSanitizer::sanitizeClassList((string) ($adv['css_class'] ?? ''));
        $inner = $this->renderWidgetInner($widget, $id);

        return '<div id="vb-el-'.e($id).'" class="vb-widget vb-widget-'.e($type).' '.$extraClass.'" data-vb-id="'.e($id).'" data-vb-type="widget" data-vb-widget="'.e($type).'">'
            .$inner
            .'</div>';
    }

    public function renderWidgetInner(array $widget, string $id): string
    {
        $type = (string) ($widget['type'] ?? 'text');
        $c = is_array($widget['content'] ?? null) ? $widget['content'] : [];
        $s = is_array($widget['style'] ?? null) ? $widget['style'] : [];

        return match ($type) {
            'heading' => $this->renderHeading($c, $s),
            'text' => '<div class="vb-rich-text">'.HtmlSanitizer::sanitizeRichHtml((string) ($c['html'] ?? '')).'</div>',
            'button' => $this->renderButton($c),
            'image' => $this->renderImage($c, $s),
            'icon_box' => $this->renderIconBox($c, $s),
            'spacer' => '<div class="vb-spacer" aria-hidden="true"></div>',
            'divider' => $this->renderDivider($s),
            'video' => $this->renderVideo($c, $s),
            'html' => '<div class="vb-html-embed">'.HtmlSanitizer::sanitizeRichHtml((string) ($c['html'] ?? ''), true).'</div>',
            'hero' => $this->renderHero($c, $s),
            'three_hero' => $this->renderThreeHero($c, $s, $id),
            'parallax_showcase' => $this->renderParallaxShowcase($c, $s),
            'marquee_bar' => $this->renderMarqueeBar($c, $s),
            'dish_card' => $this->renderDishCard($c, $s),
            'promo_banner' => $this->renderPromoBanner($c, $s),
            'testimonial' => $this->renderTestimonial($c, $s),
            'info_box' => $this->renderInfoBox($c, $s),
            'accordion' => $this->renderAccordion($c, $s),
            'map' => $this->renderMap($c, $s),
            'site_logo' => $this->renderSiteLogo($c, $s),
            'nav_menu' => $this->renderNavMenu($c, $s, $id),
            'social_links' => $this->renderSocialLinks($c, $s),
            default => $this->renderTastyIgniterWidget($type, $c, $s, $id),
        };
    }

    private function resolveHref(?string $url): string
    {
        $safe = HtmlSanitizer::sanitizeUrl($url);
        if ($safe === '#' || str_starts_with($safe, '#') || str_starts_with($safe, 'mailto:') || str_starts_with($safe, 'tel:') || preg_match('#^https?://#i', $safe)) {
            return $safe;
        }

        if ($safe === '/local/menus' || $safe === '/menus') {
            try {
                if (function_exists('page_url')) {
                    return (string) page_url('local.menus', ['location' => $this->themeBridge->getDefaultLocationSlug()]);
                }
            } catch (\Throwable) {}
        }

        if ($safe === '/reservation' || $safe === '/default/reservation') {
            try {
                if (function_exists('page_url')) {
                    return (string) page_url('reservation.reservation', ['location' => $this->themeBridge->getDefaultLocationSlug()]);
                }
            } catch (\Throwable) {}
        }

        if (str_starts_with($safe, '/') && !str_starts_with($safe, '//')) {
            $base = rtrim(request()->getBaseUrl(), '/');
            if ($base !== '' && ($safe === $base || str_starts_with($safe, $base.'/'))) {
                return $safe;
            }
            return url(ltrim($safe, '/'));
        }

        return $safe;
    }

    private function renderHeading(array $c, array $s): string
    {
        $allowedTags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
        $rawTag = strtolower((string) ($c['tag'] ?? 'h2'));
        $tag = in_array($rawTag, $allowedTags, true) ? $rawTag : 'h2';
        $text = nl2br(e((string) ($c['text'] ?? LangHelper::t('defaults.heading_title'))));
        $kicker = trim((string) ($c['kicker'] ?? ''));
        $kickerColor = HtmlSanitizer::sanitizeCssValue((string) ($s['kicker_color'] ?? '')) ?: 'var(--vb-primary, #ff4900)';

        $kickerHtml = $kicker !== ''
            ? '<div class="vb-heading-kicker" style="color:'.$kickerColor.'">'.e($kicker).'</div>'
            : '';

        $link = trim((string) ($c['link'] ?? ''));
        $headingEl = "<{$tag} class=\"vb-heading-text\">{$text}</{$tag}>";
        if ($link !== '') {
            $safeUrl = $this->resolveHref($link);
            $headingEl = '<a href="'.e($safeUrl).'" class="vb-heading-link">'.$headingEl.'</a>';
        }

        return $kickerHtml.$headingEl;
    }

    private function renderButton(array $c): string
    {
        $text = e((string) ($c['text'] ?? LangHelper::t('defaults.btn_text')));
        $url = e($this->resolveHref((string) ($c['url'] ?? '#')));
        $target = !empty($c['new_tab']) ? ' target="_blank" rel="noopener"' : '';
        $icon = HtmlSanitizer::sanitizeClassList((string) ($c['icon'] ?? ''));
        $fullClass = !empty($c['full_width']) ? ' vb-btn-full' : '';
        $iconHtml = $icon !== '' ? '<i class="'.e($icon).'" aria-hidden="true"></i>' : '';

        return '<a href="'.$url.'"'.$target.' class="vb-btn'.$fullClass.'"><span class="vb-btn-label">'.$text.'</span>'.$iconHtml.'</a>';
    }

    private function renderImage(array $c, array $s): string
    {
        $src = trim((string) ($c['src'] ?? ''));
        if ($src === '') {
            return '<div class="vb-img-placeholder"><i class="fa fa-image"></i><span>'.e(LangHelper::t('runtime.img_placeholder')).'</span></div>';
        }

        $safeSrc = e(HtmlSanitizer::resolveMediaUrl($src, ''));
        $alt = e((string) ($c['alt'] ?? ''));
        $w = HtmlSanitizer::sanitizeCssValue((string) ($s['width'] ?? '100%')) ?: '100%';
        $h = HtmlSanitizer::sanitizeCssValue((string) ($s['height'] ?? 'auto')) ?: 'auto';
        $fitRaw = (string) ($s['object_fit'] ?? 'cover');
        $fit = in_array($fitRaw, ['cover', 'contain', 'fill'], true) ? $fitRaw : 'cover';
        $r = max(0, (int) ($s['border_radius'] ?? 12));
        $shadow = $this->styleCompiler->shadowCss((string) ($s['shadow'] ?? 'none'));
        $imgStyle = "width:{$w};height:{$h};object-fit:{$fit};border-radius:{$r}px;".($shadow ? "box-shadow:{$shadow};" : '');

        $img = '<img src="'.$safeSrc.'" alt="'.$alt.'" class="vb-img" style="'.e($imgStyle).'" loading="lazy">';
        $link = trim((string) ($c['link'] ?? ''));
        if ($link !== '') {
            $img = '<a href="'.e($this->resolveHref($link)).'">'.$img.'</a>';
        }

        $caption = trim((string) ($c['caption'] ?? ''));
        $capHtml = $caption !== '' ? '<figcaption class="vb-img-caption">'.e($caption).'</figcaption>' : '';

        return '<figure class="vb-figure">'.$img.$capHtml.'</figure>';
    }

    private function renderIconBox(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#ffffff')) ?: '#ffffff';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: 'inherit';
        $titleColor = HtmlSanitizer::sanitizeCssValue((string) ($s['title_color'] ?? '')) ?: 'inherit';
        $ic = HtmlSanitizer::sanitizeCssValue((string) ($s['icon_color'] ?? '')) ?: 'var(--vb-primary, #ff4900)';
        $ib = HtmlSanitizer::sanitizeCssValue((string) ($s['icon_bg'] ?? '')) ?: 'rgba(255,73,0,0.10)';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#e2e8f0')) ?: '#e2e8f0';
        $r = max(0, (int) ($s['border_radius'] ?? 14));
        $shadow = $this->styleCompiler->shadowCss((string) ($s['shadow'] ?? 'sm'));
        $icon = e(HtmlSanitizer::sanitizeClassList((string) ($c['icon'] ?? 'fa fa-star')));

        $cardStyle = "background:{$bg};color:{$tc};border:1px solid {$bc};border-radius:{$r}px;".($shadow ? "box-shadow:{$shadow};" : '');
        $html = '<div class="vb-icon-box" style="'.e($cardStyle).'">'
            .'<div class="vb-icon-circle" style="color:'.e($ic).';background:'.e($ib).'"><i class="'.$icon.'"></i></div>'
            .'<h4 class="vb-icon-title" style="color:'.e($titleColor).'">'.e((string) ($c['title'] ?? '')).'</h4>'
            .'<p class="vb-icon-desc">'.nl2br(e((string) ($c['description'] ?? ''))).'</p>'
            .'</div>';

        $link = trim((string) ($c['link'] ?? ''));
        if ($link !== '') {
            return '<a href="'.e(HtmlSanitizer::sanitizeUrl($link)).'" class="vb-card-link">'.$html.'</a>';
        }

        return $html;
    }

    private function renderDivider(array $s): string
    {
        $rawLs = (string) ($s['line_style'] ?? 'solid');
        $ls = in_array($rawLs, ['solid', 'dashed', 'dotted'], true) ? $rawLs : 'solid';
        $th = max(1, min(16, (int) ($s['thickness'] ?? 1)));
        $w = HtmlSanitizer::sanitizeCssValue((string) ($s['width'] ?? '100%')) ?: '100%';
        $col = HtmlSanitizer::sanitizeCssValue((string) ($s['color'] ?? '#e2e8f0')) ?: '#e2e8f0';
        $align = (string) ($s['align'] ?? 'center');
        $margin = $align === 'left' ? '0 auto 0 0' : ($align === 'right' ? '0 0 0 auto' : '0 auto');

        return '<hr class="vb-divider" style="border:none;border-top:'.e("{$th}px {$ls} {$col}").';width:'.e($w).';margin:'.$margin.';">';
    }

    private function renderVideo(array $c, array $s): string
    {
        $url = trim((string) ($c['url'] ?? ''));
        $rawRatio = (string) ($s['aspect_ratio'] ?? '16/9');
        $ratio = in_array($rawRatio, ['16/9', '4/3', '1/1', '9/16'], true) ? $rawRatio : '16/9';
        $r = max(0, (int) ($s['border_radius'] ?? 12));
        $autoplay = !empty($c['autoplay']) ? 1 : 0;
        $muted = !empty($c['muted']) ? 1 : 0;

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/', $url, $m)) {
            $embed = 'https://www.youtube.com/embed/'.$m[1].'?autoplay='.$autoplay.'&mute='.$muted;
            return '<div class="vb-video-wrap" style="aspect-ratio:'.$ratio.';border-radius:'.$r.'px"><iframe src="'.e($embed).'" allowfullscreen loading="lazy"></iframe></div>';
        }
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
            $embed = 'https://player.vimeo.com/video/'.$m[1].'?autoplay='.$autoplay.'&muted='.$muted;
            return '<div class="vb-video-wrap" style="aspect-ratio:'.$ratio.';border-radius:'.$r.'px"><iframe src="'.e($embed).'" allowfullscreen loading="lazy"></iframe></div>';
        }
        if (preg_match('/\.mp4(\?|$)/i', $url)) {
            $safe = e(HtmlSanitizer::sanitizeUrl($url, ''));
            $attrs = 'controls playsinline'.($autoplay ? ' autoplay' : '').($muted ? ' muted' : '');
            return '<div class="vb-video-wrap" style="aspect-ratio:'.$ratio.';border-radius:'.$r.'px"><video src="'.$safe.'" '.$attrs.'></video></div>';
        }

        return '<div class="vb-img-placeholder"><i class="fa fa-video"></i><span>'.e(LangHelper::t('runtime.video_placeholder')).'</span></div>';
    }

    private function renderHero(array $c, array $s): string
    {
        $layout = ($c['layout'] ?? 'split') === 'centered' ? 'centered' : 'split';
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#111827')) ?: '#111827';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '#ffffff')) ?: '#ffffff';
        $ac = HtmlSanitizer::sanitizeCssValue((string) ($s['accent_color'] ?? '')) ?: 'var(--vb-primary, #ff4900)';
        $r = max(0, (int) ($s['border_radius'] ?? 18));
        $mh = max(180, (int) ($s['min_height'] ?? 400));

        $badge = trim((string) ($c['badge'] ?? ''));
        $title = nl2br(e((string) ($c['title'] ?? '')));
        $subtitle = nl2br(e((string) ($c['subtitle'] ?? '')));
        $pText = trim((string) ($c['primary_text'] ?? ''));
        $pUrl = e($this->resolveHref((string) ($c['primary_url'] ?? '/local/menus')));
        $sText = trim((string) ($c['secondary_text'] ?? ''));
        $sUrl = e($this->resolveHref((string) ($c['secondary_url'] ?? '/reservation')));
        $img = trim((string) ($c['image'] ?? ''));

        $actions = '';
        if ($pText !== '') {
            $actions .= '<a href="'.$pUrl.'" class="vb-btn" style="background:'.e($ac).';color:#111827">'.e($pText).'</a>';
        }
        if ($sText !== '') {
            $actions .= '<a href="'.$sUrl.'" class="vb-btn vb-btn-ghost" style="color:'.e($tc).';border-color:rgba(255,255,255,0.32)">'.e($sText).'</a>';
        }

        $imgBlock = '';
        if ($layout === 'split') {
            $imgInner = $img !== ''
                ? '<img src="'.e(HtmlSanitizer::resolveMediaUrl($img, '')).'" alt="'.e((string) ($c['title'] ?? '')).'" loading="lazy">'
                : '<div class="vb-hero-visual-placeholder"><i class="fa fa-utensils"></i><span>'.e(LangHelper::t('runtime.img_placeholder')).'</span></div>';
            $imgBlock = '<div class="vb-hero-media">'.$imgInner.'</div>';
        }

        $bgStyle = "background:{$bg};color:{$tc};border-radius:{$r}px;min-height:{$mh}px;";
        if ($layout === 'centered' && $img !== '') {
            $safeImg = HtmlSanitizer::resolveMediaUrl($img, '');
            if ($safeImg !== '') {
                $bgStyle .= "background-image:linear-gradient(rgba(15,23,42,0.68),rgba(15,23,42,0.68)),url('{$safeImg}');background-size:cover;background-position:center;";
            }
        }

        return '<div class="vb-hero vb-hero-'.$layout.'" style="'.e($bgStyle).'">'
            .'<div class="vb-hero-copy">'
            .($badge !== '' ? '<span class="vb-hero-badge" style="color:'.e($ac).'">'.e($badge).'</span>' : '')
            .'<h1 class="vb-hero-title">'.$title.'</h1>'
            .($subtitle !== '' ? '<p class="vb-hero-sub">'.$subtitle.'</p>' : '')
            .($actions !== '' ? '<div class="vb-hero-actions">'.$actions.'</div>' : '')
            .'</div>'
            .$imgBlock
            .'</div>';
    }

    private function formatEmphasizedText(string $raw, string $accentColor): string
    {
        $escaped = e($raw);
        $highlighted = preg_replace(
            '/\*([^*]+)\*/',
            '<em style="color:'.e($accentColor).';font-style:italic;font-weight:inherit">$1</em>',
            $escaped
        ) ?? $escaped;

        return nl2br($highlighted);
    }

    private function renderThreeHero(array $c, array $s, string $id): string
    {
        $rawPreset = (string) ($c['preset'] ?? 'gold_embers');
        $preset = in_array($rawPreset, ['gold_embers', 'silk_waves', 'aurora_mesh'], true)
            ? $rawPreset
            : 'gold_embers';

        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#100b09')) ?: '#100b09';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '#fcf2e4')) ?: '#fcf2e4';
        $ac = HtmlSanitizer::sanitizeCssValue((string) ($s['accent_color'] ?? '#e6c387')) ?: '#e6c387';
        $glow = HtmlSanitizer::sanitizeCssValue((string) ($s['glow_color'] ?? $ac)) ?: $ac;
        $opacity = max(0.0, min(0.95, (float) ($s['overlay_opacity'] ?? 0.58)));
        $particles = max(40, min(300, (int) ($s['particle_count'] ?? 140)));
        $mh = max(260, (int) ($s['min_height'] ?? 540));
        $r = max(0, (int) ($s['border_radius'] ?? 20));

        $fontsMap = WidgetCatalog::googleFonts();
        $fontName = (string) ($s['font_family'] ?? 'Cormorant Garamond');
        $fontStack = $fontsMap[$fontName] ?? $fontsMap['Cormorant Garamond'];

        $badge = trim((string) ($c['badge'] ?? ''));
        $title = $this->formatEmphasizedText((string) ($c['title'] ?? ''), $ac);
        $subtitle = nl2br(e((string) ($c['subtitle'] ?? '')));
        $pText = trim((string) ($c['primary_text'] ?? ''));
        $pUrl = e($this->resolveHref((string) ($c['primary_url'] ?? '/local/menus')));
        $sText = trim((string) ($c['secondary_text'] ?? ''));
        $sUrl = e($this->resolveHref((string) ($c['secondary_url'] ?? '/reservation')));
        $img = HtmlSanitizer::resolveMediaUrl((string) ($c['bg_image'] ?? ''), '');

        $actions = '';
        if ($pText !== '') {
            $actions .= '<a href="'.$pUrl.'" class="vb-btn" style="background:'.e($ac).';color:#170f0b">'.e($pText).' <span aria-hidden="true">↗</span></a>';
        }
        if ($sText !== '') {
            $actions .= '<a href="'.$sUrl.'" class="vb-btn vb-btn-ghost" style="color:'.e($tc).';border-color:'.e($ac).'">'.e($sText).' <span aria-hidden="true">↗</span></a>';
        }

        $bgStyle = "background:{$bg};color:{$tc};border-radius:{$r}px;min-height:{$mh}px;";
        if ($img !== '') {
            $bgStyle .= "background-image:url('{$img}');background-size:cover;background-position:center;";
        }

        $overlayStyle = "background:radial-gradient(ellipse at 25% 35%, transparent 0%, rgba(11,8,7,{$opacity}) 70%), linear-gradient(180deg, rgba(11,8,7,0.35), rgba(16,11,9,0.88));";
        $cfg = json_encode([
            'preset' => $preset,
            'accent' => $glow,
            'bg' => $bg,
            'count' => $particles,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return '<div class="vb-three-hero" data-vb-three="'.e($cfg).'" data-vb-parallax="24" style="'.e($bgStyle).'">'
            .'<canvas class="vb-three-canvas" id="vb-canvas-'.e($id).'" aria-hidden="true"></canvas>'
            .'<div class="vb-three-overlay" style="'.e($overlayStyle).'" aria-hidden="true"></div>'
            .'<div class="vb-three-inner vb-reveal">'
            .($badge !== '' ? '<p class="vb-three-badge" style="color:'.e($ac).'">'.e($badge).'</p>' : '')
            .'<h1 class="vb-three-title" style="font-family:'.e($fontStack).'">'.$title.'</h1>'
            .($subtitle !== '' ? '<p class="vb-three-sub">'.$subtitle.'</p>' : '')
            .($actions !== '' ? '<div class="vb-hero-actions">'.$actions.'</div>' : '')
            .'</div>'
            .'</div>';
    }

    private function renderParallaxShowcase(array $c, array $s): string
    {
        $rawLayout = (string) ($c['layout'] ?? 'left');
        $layout = in_array($rawLayout, ['left', 'right', 'depth'], true) ? $rawLayout : 'left';
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#190d0e')) ?: '#190d0e';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '#fcf2e4')) ?: '#fcf2e4';
        $ac = HtmlSanitizer::sanitizeCssValue((string) ($s['accent_color'] ?? '#e6c387')) ?: '#e6c387';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#cfa96c58')) ?: '#cfa96c58';
        $r = max(0, (int) ($s['border_radius'] ?? 18));
        $depth = max(0, min(120, (int) ($s['parallax_strength'] ?? 45)));
        $tiltClass = !empty($s['tilt_hover']) ? ' vb-tilt-card' : '';
        $revealClass = !empty($s['reveal_scroll']) ? ' vb-reveal' : '';

        $fontsMap = WidgetCatalog::googleFonts();
        $fontName = (string) ($s['font_family'] ?? 'Cormorant Garamond');
        $fontStack = $fontsMap[$fontName] ?? $fontsMap['Cormorant Garamond'];

        $kicker = trim((string) ($c['kicker'] ?? ''));
        $title = $this->formatEmphasizedText((string) ($c['title'] ?? ''), $ac);
        $desc = nl2br(e((string) ($c['description'] ?? '')));
        $btnText = trim((string) ($c['button_text'] ?? ''));
        $btnUrl = e($this->resolveHref((string) ($c['button_url'] ?? '/reservation')));
        $img = HtmlSanitizer::resolveMediaUrl((string) ($c['image'] ?? ''), '');

        $mediaHtml = '<div class="vb-ps-media'.$tiltClass.'" data-vb-parallax="'.e((string) $depth).'" style="border-color:'.e($bc).';border-radius:'.e((string) $r).'px">'
            .($img !== ''
                ? '<img src="'.e($img).'" alt="'.e(strip_tags((string) ($c['title'] ?? ''))).'" loading="lazy">'
                : '<div class="vb-hero-visual-placeholder"><i class="fa fa-sparkles"></i><span>'.e(LangHelper::t('runtime.img_placeholder')).'</span></div>')
            .'</div>';

        $copyHtml = '<div class="vb-ps-copy'.$revealClass.'">'
            .($kicker !== '' ? '<p class="vb-three-badge" style="color:'.e($ac).'">'.e($kicker).'</p>' : '')
            .'<h2 class="vb-ps-title" style="font-family:'.e($fontStack).'">'.$title.'</h2>'
            .($desc !== '' ? '<p class="vb-ps-desc">'.$desc.'</p>' : '')
            .($btnText !== '' ? '<a href="'.$btnUrl.'" class="vb-btn vb-btn-ghost" style="color:'.e($ac).';border-color:'.e($bc).'">'.e($btnText).' <span aria-hidden="true">↗</span></a>' : '')
            .'</div>';

        if ($layout === 'depth') {
            $bgImg = $img !== ''
                ? "background:{$bg};background-image:linear-gradient(270deg, rgba(16,11,9,0.92), rgba(16,11,9,0.72) 45%, rgba(16,11,9,0.35)),url('{$img}');background-size:cover;background-position:center;background-attachment:fixed;"
                : "background:radial-gradient(ellipse at 25% 50%, #3e191c, {$bg} 62%);";

            return '<div class="vb-parallax-showcase vb-ps-depth" style="'.e("{$bgImg}color:{$tc};border:1px solid {$bc};border-radius:{$r}px;").'">'
                .$copyHtml
                .'</div>';
        }

        $cardStyle = "background:radial-gradient(ellipse at 25% 45%, rgba(207,169,108,0.12), {$bg} 65%);color:{$tc};border:1px solid {$bc};border-radius:{$r}px;";

        return '<div class="vb-parallax-showcase vb-ps-'.$layout.'" style="'.e($cardStyle).'">'
            .'<div class="vb-ps-grid">'.($layout === 'left' ? $mediaHtml.$copyHtml : $copyHtml.$mediaHtml).'</div>'
            .'</div>';
    }

    private function renderMarqueeBar(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#140d0a')) ?: '#140d0a';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '#e6c387')) ?: '#e6c387';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#cfa96c58')) ?: '#cfa96c58';
        $speed = max(8, min(80, (int) ($s['speed'] ?? 26)));
        $fs = max(11, min(28, (int) ($s['font_size'] ?? 13)));
        $sep = trim((string) ($c['separator'] ?? '✦')) ?: '✦';

        $items = array_values(array_filter(array_map('trim', explode("\n", (string) ($c['items'] ?? '')))));
        if ($items === []) {
            return '';
        }

        $chunk = '';
        foreach ($items as $item) {
            $chunk .= '<span class="vb-mq-item">'.e($item).'</span><span class="vb-mq-sep" aria-hidden="true">'.e($sep).'</span>';
        }

        return '<div class="vb-marquee" style="'.e("background:{$bg};color:{$tc};border-block:1px solid {$bc};font-size:{$fs}px;--vb-mq-speed:{$speed}s;").'">'
            .'<div class="vb-marquee-track"><div class="vb-marquee-group">'.$chunk.'</div><div class="vb-marquee-group" aria-hidden="true">'.$chunk.'</div></div>'
            .'</div>';
    }

    private function renderDishCard(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#ffffff')) ?: '#ffffff';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: 'inherit';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#e2e8f0')) ?: '#e2e8f0';
        $badgeCol = HtmlSanitizer::sanitizeCssValue((string) ($s['badge_color'] ?? '')) ?: 'var(--vb-primary, #ff4900)';
        $r = max(0, (int) ($s['border_radius'] ?? 16));
        $shadow = $this->styleCompiler->shadowCss((string) ($s['shadow'] ?? 'md'));

        $img = trim((string) ($c['image'] ?? ''));
        $imgHtml = $img !== ''
            ? '<img src="'.e(HtmlSanitizer::resolveMediaUrl($img, '')).'" alt="'.e((string) ($c['title'] ?? '')).'" loading="lazy">'
            : '<div class="vb-dish-placeholder"><i class="fa fa-camera"></i></div>';

        $badge = trim((string) ($c['badge'] ?? ''));
        $btnText = trim((string) ($c['button_text'] ?? ''));
        $btnUrl = e($this->resolveHref((string) ($c['button_url'] ?? '/local/menus')));

        return '<article class="vb-dish-card" style="'.e("background:{$bg};color:{$tc};border:1px solid {$bc};border-radius:{$r}px;".($shadow ? "box-shadow:{$shadow};" : '')).'">'
            .'<div class="vb-dish-media">'.$imgHtml
            .($badge !== '' ? '<span class="vb-dish-badge" style="background:'.e($badgeCol).'">'.e($badge).'</span>' : '')
            .'</div>'
            .'<div class="vb-dish-body">'
            .'<div class="vb-dish-head"><h4>'.e((string) ($c['title'] ?? '')).'</h4><span class="vb-dish-price">'.e((string) ($c['price'] ?? '')).'</span></div>'
            .'<p class="vb-dish-desc">'.nl2br(e((string) ($c['description'] ?? ''))).'</p>'
            .($btnText !== '' ? '<a href="'.$btnUrl.'" class="vb-btn vb-btn-sm">'.e($btnText).'</a>' : '')
            .'</div></article>';
    }

    private function renderPromoBanner(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '')) ?: 'var(--vb-primary, #ff4900)';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '#ffffff')) ?: '#ffffff';
        $r = max(0, (int) ($s['border_radius'] ?? 14));
        $code = trim((string) ($c['coupon_code'] ?? ''));
        $btn = trim((string) ($c['button_text'] ?? ''));
        $url = e($this->resolveHref((string) ($c['button_url'] ?? '/local/menus')));

        return '<div class="vb-promo-banner" style="'.e("background:{$bg};color:{$tc};border-radius:{$r}px;").'">'
            .'<div class="vb-promo-copy"><h3>'.e((string) ($c['title'] ?? '')).'</h3><p>'.e((string) ($c['subtitle'] ?? '')).'</p></div>'
            .'<div class="vb-promo-actions">'
            .($code !== '' ? '<button type="button" class="vb-coupon-chip" data-vb-copy="'.e($code).'" title="'.e(LangHelper::t('runtime.copy_title')).'"><span>'.e($code).'</span><i class="fa fa-copy"></i></button>' : '')
            .($btn !== '' ? '<a href="'.$url.'" class="vb-btn vb-btn-light">'.e($btn).'</a>' : '')
            .'</div></div>';
    }

    private function renderTestimonial(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#ffffff')) ?: '#ffffff';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: 'inherit';
        $sc = HtmlSanitizer::sanitizeCssValue((string) ($s['star_color'] ?? '#f59e0b')) ?: '#f59e0b';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#e2e8f0')) ?: '#e2e8f0';
        $r = max(0, (int) ($s['border_radius'] ?? 14));
        $shadow = $this->styleCompiler->shadowCss((string) ($s['shadow'] ?? 'sm'));
        $stars = max(1, min(5, (int) ($c['stars'] ?? 5)));

        return '<blockquote class="vb-testimonial" style="'.e("background:{$bg};color:{$tc};border:1px solid {$bc};border-radius:{$r}px;".($shadow ? "box-shadow:{$shadow};" : '')).'">'
            .'<div class="vb-stars" style="color:'.e($sc).'">'.str_repeat('★', $stars).'</div>'
            .'<p class="vb-quote">“'.nl2br(e((string) ($c['quote'] ?? ''))).'”</p>'
            .'<footer class="vb-quote-author"><strong>'.e((string) ($c['author'] ?? '')).'</strong><span>'.e((string) ($c['role'] ?? '')).'</span></footer>'
            .'</blockquote>';
    }

    private function renderInfoBox(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#ffffff')) ?: '#ffffff';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: 'inherit';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#e2e8f0')) ?: '#e2e8f0';
        $r = max(0, (int) ($s['border_radius'] ?? 14));

        $rows = array_filter(array_map('trim', explode("\n", (string) ($c['items'] ?? ''))));
        $itemsHtml = '';
        foreach ($rows as $row) {
            $itemsHtml .= '<li>'.e($row).'</li>';
        }

        $meta = '';
        if (!empty($c['address'])) $meta .= '<div><i class="fa fa-map-marker-alt"></i> '.e((string) $c['address']).'</div>';
        if (!empty($c['phone'])) $meta .= '<div><i class="fa fa-phone"></i> '.e((string) $c['phone']).'</div>';
        if (!empty($c['email'])) $meta .= '<div><i class="fa fa-envelope"></i> '.e((string) $c['email']).'</div>';

        return '<div class="vb-info-box" style="'.e("background:{$bg};color:{$tc};border:1px solid {$bc};border-radius:{$r}px;").'">'
            .'<h4>'.e((string) ($c['title'] ?? LangHelper::t('defaults.info_title'))).'</h4>'
            .($itemsHtml ? '<ul class="vb-info-hours">'.$itemsHtml.'</ul>' : '')
            .($meta ? '<div class="vb-info-meta">'.$meta.'</div>' : '')
            .'</div>';
    }

    private function renderAccordion(array $c, array $s): string
    {
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#ffffff')) ?: '#ffffff';
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: 'inherit';
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '#e2e8f0')) ?: '#e2e8f0';
        $r = max(0, (int) ($s['border_radius'] ?? 12));

        $lines = array_filter(array_map('trim', explode("\n", (string) ($c['items'] ?? ''))));
        $out = '<div class="vb-accordion">';
        foreach ($lines as $idx => $line) {
            $parts = explode('|', $line, 2);
            $q = trim($parts[0] ?? LangHelper::t('runtime.question_fallback'));
            $a = trim($parts[1] ?? '');
            $open = $idx === 0 ? ' open' : '';
            $out .= '<details class="vb-acc-item"'.$open.' style="'.e("background:{$bg};color:{$tc};border:1px solid {$bc};border-radius:{$r}px;").'">'
                .'<summary class="vb-acc-q">'.e($q).'</summary>'
                .'<div class="vb-acc-a">'.nl2br(e($a)).'</div>'
                .'</details>';
        }

        return $out.'</div>';
    }

    private function renderMap(array $c, array $s): string
    {
        $query = urlencode(trim((string) ($c['query'] ?? LangHelper::t('defaults.map_query'))));
        $zoom = max(4, min(20, (int) ($c['zoom'] ?? 15)));
        $h = max(180, (int) ($s['height'] ?? 340));
        $r = max(0, (int) ($s['border_radius'] ?? 14));
        $src = "https://maps.google.com/maps?q={$query}&z={$zoom}&output=embed";

        return '<div class="vb-map-wrap" style="height:'.$h.'px;border-radius:'.$r.'px"><iframe src="'.e($src).'" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>';
    }

    private function renderSiteLogo(array $c, array $s): string
    {
        $link = e($this->resolveHref((string) ($c['link'] ?? '/')));
        $h = max(20, (int) ($s['height'] ?? 44));
        $fs = max(12, (int) ($s['font_size'] ?? 22));
        $tc = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: 'inherit';
        $img = trim((string) ($c['custom_image'] ?? ''));

        if ($img === '') {
            $theme = $this->themeBridge->getActiveTheme();
            $logoField = $theme ? ($theme->logo_image ?? null) : null;
            if ($logoField && function_exists('media_url')) {
                $img = (string) media_url($logoField);
            }
        }

        if ($img !== '') {
            $inner = '<img src="'.e(HtmlSanitizer::resolveMediaUrl($img, '')).'" alt="'.e((string) setting('site_name', 'Store')).'" style="height:'.$h.'px;width:auto;object-fit:contain;">';
        } else {
            $label = trim((string) ($c['text_fallback'] ?? '')) ?: (string) setting('site_name', 'TastyIgniter');
            $inner = '<span style="font-weight:700;font-size:'.$fs.'px;color:'.e($tc).'">'.e($label).'</span>';
        }

        return '<a href="'.$link.'" class="vb-site-logo">'.$inner.'</a>';
    }

    private function renderNavMenu(array $c, array $s, string $id): string
    {
        $mode = ($c['mode'] ?? 'custom') === 'ti_nav' ? 'ti_nav' : 'custom';
        if ($mode === 'ti_nav') {
            $menuCode = (string) ($c['ti_menu_code'] ?? 'main-menu');
            $rendered = $this->themeBridge->renderTastyIgniterWidget('nav', ['code' => $menuCode], $id);
            if (!str_contains($rendered, 'vb-widget-notice')) {
                return '<div class="vb-ti-nav-wrap">'.$rendered.'</div>';
            }
        }

        $orient = ($c['orientation'] ?? 'horizontal') === 'vertical' ? 'vertical' : 'horizontal';
        $gap = max(4, (int) ($s['gap'] ?? 20));
        $fs = max(11, (int) ($s['font_size'] ?? 15));
        $fw = max(400, min(800, (int) ($s['font_weight'] ?? 500)));
        $lc = HtmlSanitizer::sanitizeCssValue((string) ($s['link_color'] ?? '')) ?: 'inherit';

        $links = array_filter(array_map('trim', explode("\n", (string) ($c['links'] ?? ''))));
        $items = '';
        foreach ($links as $line) {
            $parts = explode('|', $line, 2);
            $label = trim($parts[0] ?? 'Link');
            $url = trim($parts[1] ?? '#');
            $items .= '<a href="'.e($this->resolveHref($url)).'" class="vb-nav-link" style="color:'.e($lc).'">'.e($label).'</a>';
        }

        $linksPanelId = 'vb-nav-links-'.e($id);
        $toggleBtn = $orient === 'horizontal'
            ? '<button type="button" class="vb-nav-toggle" aria-expanded="false" aria-controls="'.$linksPanelId.'" aria-label="Menu" style="color:'.e($lc).'"><i class="fa fa-bars" aria-hidden="true"></i></button>'
            : '';
        $linksWrap = $orient === 'horizontal'
            ? '<div class="vb-nav-links" id="'.$linksPanelId.'">'.$items.'</div>'
            : $items;

        return '<nav class="vb-nav-menu vb-nav-'.$orient.'" style="gap:'.$gap.'px;font-size:'.$fs.'px;font-weight:'.$fw.'">'.$toggleBtn.$linksWrap.'</nav>';
    }

    private function renderSocialLinks(array $c, array $s): string
    {
        $size = max(24, (int) ($s['size'] ?? 38));
        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '#f1f5f9')) ?: '#f1f5f9';
        $ic = HtmlSanitizer::sanitizeCssValue((string) ($s['icon_color'] ?? '')) ?: 'inherit';

        $map = [
            'instagram' => 'fab fa-instagram',
            'facebook' => 'fab fa-facebook-f',
            'tiktok' => 'fab fa-tiktok',
            'whatsapp' => 'fab fa-whatsapp',
        ];
        $out = '<div class="vb-social-row">';
        foreach ($map as $key => $iconClass) {
            $url = trim((string) ($c[$key] ?? ''));
            if ($url === '') {
                continue;
            }
            $out .= '<a href="'.e(HtmlSanitizer::sanitizeUrl($url)).'" target="_blank" rel="noopener" class="vb-social-btn" style="'.e("width:{$size}px;height:{$size}px;background:{$bg};color:{$ic}").'" aria-label="'.e($key).'"><i class="'.$iconClass.'"></i></a>';
        }

        return $out.'</div>';
    }

    private function renderTastyIgniterWidget(string $type, array $c, array $s, string $id): string
    {
        $component = (string) ($c['component'] ?? '');
        if ($component === '') {
            return '<div class="vb-widget-notice">'.LangHelper::t('runtime.unknown_widget', ['type' => e($type)]).'</div>';
        }

        $props = array_diff_key($c, ['component' => true, 'wrapper_title' => true]);
        foreach (['isGrouped', 'showThumb', 'hideMenuSearch', 'hideUnavailableItems'] as $boolProp) {
            if (array_key_exists($boolProp, $props)) {
                $props[$boolProp] = filter_var($props[$boolProp], FILTER_VALIDATE_BOOLEAN);
            }
        }

        $title = trim((string) ($c['wrapper_title'] ?? ''));

        $presets = StyleCompiler::tiThemePresets();
        $skinKey = HtmlSanitizer::sanitizeId((string) ($s['theme_preset'] ?? ''));
        $skin = ($skinKey !== '' && isset($presets[$skinKey])) ? $presets[$skinKey] : null;

        $bg = HtmlSanitizer::sanitizeCssValue((string) ($s['bg_color'] ?? '')) ?: ($skin['bg'] ?? '');
        $cardBg = HtmlSanitizer::sanitizeCssValue((string) ($s['card_bg'] ?? '')) ?: ($skin['card_bg'] ?? '');
        $textCol = HtmlSanitizer::sanitizeCssValue((string) ($s['text_color'] ?? '')) ?: ($skin['text'] ?? '');
        $mutedCol = HtmlSanitizer::sanitizeCssValue((string) ($s['muted_color'] ?? '')) ?: ($skin['muted'] ?? '');
        $bc = HtmlSanitizer::sanitizeCssValue((string) ($s['border_color'] ?? '')) ?: ($skin['border'] ?? '');
        $accent = HtmlSanitizer::sanitizeCssValue((string) ($s['accent_color'] ?? '')) ?: ($skin['accent'] ?? '');
        $btnText = HtmlSanitizer::sanitizeCssValue((string) ($s['button_text_color'] ?? '')) ?: ($skin['btn_text'] ?? '');
        $chipBg = $skin['chip_bg'] ?? '';
        $inputBg = $skin['input_bg'] ?? $cardBg;

        $rawRadius = $s['border_radius'] ?? '';
        $r = ($rawRadius !== '' && is_numeric($rawRadius)) ? max(0, (int) $rawRadius) : (int) ($skin['radius'] ?? 0);

        $shadowPreset = (string) ($s['card_shadow'] ?? 'none');
        $cardShadow = $shadowPreset !== 'none'
            ? $this->styleCompiler->shadowCss($shadowPreset)
            : ($skin['shadow'] ?? '');

        $fontsMap = WidgetCatalog::googleFonts();
        $fontName = (string) ($s['font_family'] ?? '');
        if ($fontName === '' && $skin) {
            $fontName = (string) ($skin['font'] ?? '');
        }
        $fontStack = ($fontName !== '' && isset($fontsMap[$fontName])) ? $fontsMap[$fontName] : '';

        $hasCustomStyling = $skin !== null
            || $bg !== '' || $cardBg !== '' || $textCol !== '' || $mutedCol !== ''
            || $bc !== '' || $accent !== '' || $btnText !== '' || $fontStack !== '' || $cardShadow !== '';

        $vars = [];
        if ($bg !== '') {
            $vars[] = "--ti-bg:{$bg}";
            $vars[] = "background:{$bg}";
        }
        if ($cardBg !== '') {
            $vars[] = "--ti-card-bg:{$cardBg}";
        }
        if ($textCol !== '') {
            $vars[] = "--ti-text:{$textCol}";
            $vars[] = "color:{$textCol}";
        }
        if ($mutedCol !== '') {
            $vars[] = "--ti-muted:{$mutedCol}";
        }
        if ($bc !== '') {
            $vars[] = "--ti-border:{$bc}";
        }
        if ($accent !== '') {
            $vars[] = "--ti-accent:{$accent}";
        }
        if ($btnText !== '') {
            $vars[] = "--ti-btn-text:{$btnText}";
        }
        if ($chipBg !== '') {
            $vars[] = "--ti-chip-bg:{$chipBg}";
        }
        if ($inputBg !== '') {
            $vars[] = "--ti-input-bg:{$inputBg}";
        }
        if ($r > 0) {
            $vars[] = "--ti-radius:{$r}px";
            $vars[] = "border-radius:{$r}px";
        }
        if ($cardShadow !== '') {
            $vars[] = "--ti-card-shadow:{$cardShadow}";
        }
        if ($fontStack !== '') {
            $vars[] = "--ti-font:{$fontStack}";
            $vars[] = "font-family:{$fontStack}";
        }
        if ($bg !== '' || $bc !== '') {
            if ($bc !== '') {
                $vars[] = "border:1px solid {$bc}";
            }
            $vars[] = 'padding:18px';
        }

        $classes = ['vb-ti-widget'];
        if ($hasCustomStyling) {
            $classes[] = 'vb-ti-themed';
        }
        if ($skin !== null) {
            $classes[] = 'vb-ti-skin-'.$skinKey;
        }
        $menuCols = (string) ($s['menu_columns'] ?? '2');
        if (in_array($menuCols, ['1', '3'], true)) {
            $classes[] = 'vb-ti-cols-'.$menuCols;
        }
        $catStyle = (string) ($s['category_style'] ?? 'pills');
        if (in_array($catStyle, ['chips', 'underline'], true)) {
            $classes[] = 'vb-ti-cats-'.$catStyle;
        }
        if (!array_key_exists('card_hover_lift', $s) || !empty($s['card_hover_lift'])) {
            $classes[] = 'vb-ti-hover';
        }

        $wrapStyle = $vars !== [] ? implode(';', $vars).';' : '';
        $rendered = $this->themeBridge->renderTastyIgniterWidget($component, $props, $id);

        return '<div class="'.e(implode(' ', $classes)).'" style="'.e($wrapStyle).'">'
            .($title !== '' ? '<h3 class="vb-ti-widget-title">'.e($title).'</h3>' : '')
            .$rendered
            .'</div>';
    }
}
