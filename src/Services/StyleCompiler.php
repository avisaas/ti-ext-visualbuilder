<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

class StyleCompiler
{
    public function compileGlobalHead(array $globalStyles): string
    {
        $defaults = WidgetCatalog::defaultGlobalStyles();
        $colors = array_merge($defaults['colors'], $globalStyles['colors'] ?? []);
        $typo = array_merge($defaults['typography'], $globalStyles['typography'] ?? []);
        $layout = array_merge($defaults['layout'], $globalStyles['layout'] ?? []);
        $customCss = HtmlSanitizer::sanitizeCustomCss($globalStyles['custom_css'] ?? '');

        $fontsMap = WidgetCatalog::googleFonts();
        $headingFontName = (string) ($typo['heading_font'] ?? 'Inter');
        $bodyFontName = (string) ($typo['body_font'] ?? 'Inter');
        $headingFontStack = $fontsMap[$headingFontName] ?? $fontsMap['Inter'];
        $bodyFontStack = $fontsMap[$bodyFontName] ?? $fontsMap['Inter'];

        $links = '';
        $fontsToLoad = array_unique(array_filter([$headingFontName, $bodyFontName], fn ($f) => $f && $f !== 'System Default' && isset($fontsMap[$f])));
        if ($fontsToLoad !== []) {
            $families = array_map(fn ($f) => 'family='.urlencode($f).':wght@400;500;600;700;800', $fontsToLoad);
            $href = 'https://fonts.googleapis.com/css2?'.implode('&', $families).'&display=swap';
            $links = '<link rel="stylesheet" id="vb-google-fonts" href="'.e($href).'">'."\n";
        }

        $p = HtmlSanitizer::sanitizeCssValue($colors['primary']) ?: '#ff4900';
        $s = HtmlSanitizer::sanitizeCssValue($colors['secondary']) ?: '#1e293b';
        $a = HtmlSanitizer::sanitizeCssValue($colors['accent']) ?: '#f59e0b';
        $bg = HtmlSanitizer::sanitizeCssValue($colors['background']) ?: '#ffffff';
        $sf = HtmlSanitizer::sanitizeCssValue($colors['surface']) ?: '#f8fafc';
        $tx = HtmlSanitizer::sanitizeCssValue($colors['text']) ?: '#0f172a';
        $mu = HtmlSanitizer::sanitizeCssValue($colors['muted']) ?: '#64748b';
        $bd = HtmlSanitizer::sanitizeCssValue($colors['border']) ?: '#e2e8f0';

        $baseSize = max(12, min(24, (int) ($typo['base_size'] ?? 16)));
        $headingWeight = max(400, min(900, (int) ($typo['heading_weight'] ?? 700)));
        $lineHeight = HtmlSanitizer::sanitizeCssValue((string) ($typo['line_height'] ?? '1.6')) ?: '1.6';

        $containerW = max(800, min(1920, (int) ($layout['container_width'] ?? 1200)));
        $radius = max(0, min(60, (int) ($layout['border_radius'] ?? 12)));
        $btnRadius = max(0, min(999, (int) ($layout['button_radius'] ?? 8)));
        $btnPy = max(4, min(40, (int) ($layout['button_padding_y'] ?? 12)));
        $btnPx = max(8, min(80, (int) ($layout['button_padding_x'] ?? 24)));

        $css = <<<CSS
:root {
  --vb-primary: {$p};
  --vb-secondary: {$s};
  --vb-accent: {$a};
  --vb-bg: {$bg};
  --vb-surface: {$sf};
  --vb-text: {$tx};
  --vb-muted: {$mu};
  --vb-border: {$bd};
  --vb-font-heading: {$headingFontStack};
  --vb-font-body: {$bodyFontStack};
  --vb-base-size: {$baseSize}px;
  --vb-heading-weight: {$headingWeight};
  --vb-line-height: {$lineHeight};
  --vb-container-width: {$containerW}px;
  --vb-radius: {$radius}px;
  --vb-btn-radius: {$btnRadius}px;
  --vb-btn-py: {$btnPy}px;
  --vb-btn-px: {$btnPx}px;
  --bs-primary: {$p};
  --bs-link-color: {$p};
  --bs-body-bg: {$bg};
  --bs-body-color: {$tx};
  --bs-body-font-family: {$bodyFontStack};
  --color-primary: {$p};
  --color-surface: {$sf};
  --color-body: {$bg};
  --color-text: {$tx};
}
body {
  background-color: var(--vb-bg);
  color: var(--vb-text);
  font-family: var(--vb-font-body);
  font-size: var(--vb-base-size);
  line-height: var(--vb-line-height);
}
h1, h2, h3, h4, h5, h6, .vb-heading-text {
  font-family: var(--vb-font-heading);
  font-weight: var(--vb-heading-weight);
}
.btn-primary, .vb-btn-primary {
  background-color: var(--vb-primary) !important;
  border-color: var(--vb-primary) !important;
  border-radius: var(--vb-btn-radius);
}
{$customCss}
CSS;

        return $links.'<style id="vb-global-styles">'."\n".$css."\n</style>";
    }

    public function compileLayoutCss(array $payload): string
    {
        $sections = $payload['sections'] ?? [];
        if (!is_array($sections)) {
            return '';
        }

        $desktop = [];
        $tablet = [];
        $mobile = [];
        $fontsMap = WidgetCatalog::googleFonts();

        foreach ($sections as $section) {
            if (!is_array($section) || empty($section['id'])) {
                continue;
            }

            $secId = HtmlSanitizer::sanitizeId((string) $section['id']);
            if ($secId === '') {
                continue;
            }
            $sel = '#vb-el-'.$secId;
            $settings = $section['settings'] ?? [];
            $style = $section['style'] ?? [];
            $adv = $section['advanced'] ?? [];

            $rules = [];
            $bgType = (string) ($style['background_type'] ?? 'none');
            if ($bgType === 'color' && !empty($style['background_color'])) {
                $v = HtmlSanitizer::sanitizeCssValue((string) $style['background_color']);
                if ($v) $rules[] = "background-color: {$v};";
            } elseif ($bgType === 'gradient') {
                $from = HtmlSanitizer::sanitizeCssValue((string) ($style['gradient_from'] ?? '#111827')) ?: '#111827';
                $to = HtmlSanitizer::sanitizeCssValue((string) ($style['gradient_to'] ?? '#334155')) ?: '#334155';
                $angle = HtmlSanitizer::sanitizeCssValue((string) ($style['gradient_angle'] ?? '135deg')) ?: '135deg';
                $rules[] = "background: linear-gradient({$angle}, {$from}, {$to});";
            } elseif ($bgType === 'image' && !empty($style['background_image'])) {
                $img = HtmlSanitizer::resolveMediaUrl((string) $style['background_image'], '');
                if ($img !== '') {
                    $overlay = HtmlSanitizer::sanitizeCssValue((string) ($style['overlay_color'] ?? ''));
                    if ($overlay) {
                        $rules[] = "background-image: linear-gradient({$overlay}, {$overlay}), url('{$img}');";
                    } else {
                        $rules[] = "background-image: url('{$img}');";
                    }
                    $rules[] = 'background-size: cover; background-position: center;';
                }
            }

            if (!empty($style['color'])) {
                $v = HtmlSanitizer::sanitizeCssValue((string) $style['color']);
                if ($v) $rules[] = "color: {$v};";
            }
            $rules = array_merge($rules, $this->compileBoxAndBorder($style, $adv));
            if ($rules !== []) {
                $desktop[] = $sel.' { '.implode(' ', $rules).' }';
            }

            // Inner container max-width & gap
            $innerRules = [];
            if (($settings['container'] ?? 'boxed') === 'boxed') {
                $mw = HtmlSanitizer::sanitizeCssValue((string) ($settings['max_width'] ?? ''));
                $innerRules[] = $mw ? "max-width: {$mw};" : 'max-width: var(--vb-container-width, 1200px);';
            } else {
                $innerRules[] = 'max-width: 100%;';
            }
            if (!empty($settings['gap'])) {
                $gap = HtmlSanitizer::sanitizeCssValue((string) $settings['gap']);
                if ($gap) $innerRules[] = "gap: {$gap};";
            }
            if (!empty($settings['align_items'])) {
                $ai = HtmlSanitizer::sanitizeCssValue((string) $settings['align_items']);
                if ($ai) $innerRules[] = "align-items: {$ai};";
            }
            $desktop[] = $sel.' > .vb-section-inner { '.implode(' ', $innerRules).' }';

            // Responsive section rules
            if (!empty($adv['hide_desktop'])) {
                $desktop[] = '@media (min-width: 1025px) { '.$sel.' { display: none !important; } }';
            }
            if (!empty($adv['hide_tablet'])) {
                $tablet[] = $sel.' { display: none !important; }';
            }
            if (!empty($adv['hide_mobile'])) {
                $mobile[] = $sel.' { display: none !important; }';
            }
            if (!empty($adv['custom_css'])) {
                $desktop[] = $sel.' { '.HtmlSanitizer::sanitizeCustomCss((string) $adv['custom_css']).' }';
            }

            // Columns
            $columns = is_array($section['columns'] ?? null) ? $section['columns'] : [];
            $colCount = max(1, count($columns));
            $templateCols = [];
            foreach ($columns as $col) {
                if (!is_array($col) || empty($col['id'])) {
                    continue;
                }
                $colId = HtmlSanitizer::sanitizeId((string) $col['id']);
                $colSel = '#vb-el-'.$colId;
                $w = isset($col['width']) ? (float) $col['width'] : (100 / $colCount);
                $templateCols[] = round($w, 3).'fr';

                $colStyle = $col['style'] ?? [];
                $colAdv = $col['advanced'] ?? [];
                $colRules = [];
                if (!empty($colStyle['background_color'])) {
                    $v = HtmlSanitizer::sanitizeCssValue((string) $colStyle['background_color']);
                    if ($v) $colRules[] = "background-color: {$v};";
                }
                if (!empty($col['settings']['vertical_align'])) {
                    $va = HtmlSanitizer::sanitizeCssValue((string) $col['settings']['vertical_align']);
                    if ($va) $colRules[] = "justify-content: {$va};";
                }
                $colRules = array_merge($colRules, $this->compileBoxAndBorder($colStyle, $colAdv));
                if ($colRules !== []) {
                    $desktop[] = $colSel.' { '.implode(' ', $colRules).' }';
                }
                if (!empty($colAdv['custom_css'])) {
                    $desktop[] = $colSel.' { '.HtmlSanitizer::sanitizeCustomCss((string) $colAdv['custom_css']).' }';
                }

                foreach (($col['widgets'] ?? []) as $widget) {
                    if (!is_array($widget) || empty($widget['id'])) {
                        continue;
                    }
                    $this->compileWidgetCss($widget, $fontsMap, $desktop, $tablet, $mobile);
                }
            }

            if ($templateCols !== []) {
                $desktop[] = $sel.' > .vb-section-inner { grid-template-columns: '.implode(' ', $templateCols).'; }';
            }
        }

        $out = implode("\n", $desktop);
        if ($tablet !== []) {
            $out .= "\n@media (max-width: 1024px) {\n".implode("\n", $tablet)."\n}";
        }
        if ($mobile !== []) {
            $out .= "\n@media (max-width: 767px) {\n".implode("\n", $mobile)."\n}";
        }

        return trim($out);
    }

    private function compileWidgetCss(array $widget, array $fontsMap, array &$desktop, array &$tablet, array &$mobile): void
    {
        $id = HtmlSanitizer::sanitizeId((string) $widget['id']);
        if ($id === '') {
            return;
        }

        $sel = '#vb-el-'.$id;
        $type = (string) ($widget['type'] ?? '');
        $style = $widget['style'] ?? [];
        $adv = $widget['advanced'] ?? [];

        $wrapRules = $this->compileBoxAndBorder($style, $adv);
        if (!empty($style['align'])) {
            $a = HtmlSanitizer::sanitizeCssValue((string) $style['align']);
            if ($a) $wrapRules[] = "text-align: {$a};";
        }
        if ($wrapRules !== []) {
            $desktop[] = $sel.' { '.implode(' ', $wrapRules).' }';
        }

        if (!empty($adv['hide_desktop'])) {
            $desktop[] = '@media (min-width: 1025px) { '.$sel.' { display: none !important; } }';
        }
        if (!empty($adv['hide_tablet'])) {
            $tablet[] = $sel.' { display: none !important; }';
        }
        if (!empty($adv['hide_mobile'])) {
            $mobile[] = $sel.' { display: none !important; }';
        }
        if (!empty($adv['custom_css'])) {
            $desktop[] = $sel.' { '.HtmlSanitizer::sanitizeCustomCss((string) $adv['custom_css']).' }';
        }

        if ($type === 'heading') {
            $hRules = [];
            if (!empty($style['color'])) $hRules[] = 'color: '.HtmlSanitizer::sanitizeCssValue((string) $style['color']).';';
            if (!empty($style['font_family']) && isset($fontsMap[$style['font_family']])) {
                $hRules[] = 'font-family: '.$fontsMap[$style['font_family']].';';
            }
            if (!empty($style['font_size'])) $hRules[] = 'font-size: '.(int) $style['font_size'].'px;';
            if (!empty($style['font_weight'])) $hRules[] = 'font-weight: '.(int) $style['font_weight'].';';
            if (!empty($style['line_height'])) $hRules[] = 'line-height: '.HtmlSanitizer::sanitizeCssValue((string) $style['line_height']).';';
            if (!empty($style['letter_spacing'])) $hRules[] = 'letter-spacing: '.HtmlSanitizer::sanitizeCssValue((string) $style['letter_spacing']).';';
            if ($hRules !== []) $desktop[] = $sel.' .vb-heading-text { '.implode(' ', $hRules).' }';
            if (!empty($style['font_size_tablet'])) $tablet[] = $sel.' .vb-heading-text { font-size: '.(int) $style['font_size_tablet'].'px; }';
            if (!empty($style['font_size_mobile'])) $mobile[] = $sel.' .vb-heading-text { font-size: '.(int) $style['font_size_mobile'].'px; }';
        } elseif ($type === 'text') {
            $tRules = [];
            if (!empty($style['color'])) $tRules[] = 'color: '.HtmlSanitizer::sanitizeCssValue((string) $style['color']).';';
            if (!empty($style['font_family']) && isset($fontsMap[$style['font_family']])) {
                $tRules[] = 'font-family: '.$fontsMap[$style['font_family']].';';
            }
            if (!empty($style['font_size'])) $tRules[] = 'font-size: '.(int) $style['font_size'].'px;';
            if (!empty($style['line_height'])) $tRules[] = 'line-height: '.HtmlSanitizer::sanitizeCssValue((string) $style['line_height']).';';
            if ($tRules !== []) $desktop[] = $sel.' .vb-rich-text { '.implode(' ', $tRules).' }';
            if (!empty($style['font_size_tablet'])) $tablet[] = $sel.' .vb-rich-text { font-size: '.(int) $style['font_size_tablet'].'px; }';
            if (!empty($style['font_size_mobile'])) $mobile[] = $sel.' .vb-rich-text { font-size: '.(int) $style['font_size_mobile'].'px; }';
        } elseif ($type === 'button') {
            $bRules = [];
            $bg = HtmlSanitizer::sanitizeCssValue((string) ($style['bg_color'] ?? '')) ?: 'var(--vb-primary, #ff4900)';
            $tc = HtmlSanitizer::sanitizeCssValue((string) ($style['text_color'] ?? '#ffffff')) ?: '#ffffff';
            $bRules[] = "background-color: {$bg}; color: {$tc};";
            if (!empty($style['border_color'])) $bRules[] = 'border-color: '.HtmlSanitizer::sanitizeCssValue((string) $style['border_color']).'; border-style: solid;';
            if (isset($style['border_width']) && $style['border_width'] !== '') $bRules[] = 'border-width: '.(int) $style['border_width'].'px;';
            if (isset($style['border_radius']) && $style['border_radius'] !== '') $bRules[] = 'border-radius: '.(int) $style['border_radius'].'px;';
            if (!empty($style['font_size'])) $bRules[] = 'font-size: '.(int) $style['font_size'].'px;';
            if (!empty($style['font_weight'])) $bRules[] = 'font-weight: '.(int) $style['font_weight'].';';
            $py = isset($style['padding_y']) && $style['padding_y'] !== '' ? (int) $style['padding_y'] : 12;
            $px = isset($style['padding_x']) && $style['padding_x'] !== '' ? (int) $style['padding_x'] : 26;
            $bRules[] = "padding: {$py}px {$px}px;";
            $desktop[] = $sel.' .vb-btn { '.implode(' ', $bRules).' }';
            if (!empty($style['hover_bg_color'])) {
                $hbg = HtmlSanitizer::sanitizeCssValue((string) $style['hover_bg_color']);
                if ($hbg) $desktop[] = $sel.' .vb-btn:hover { background-color: '.$hbg.'; }';
            }
        } elseif ($type === 'spacer') {
            $h = isset($style['height']) ? max(4, (int) $style['height']) : 40;
            $desktop[] = $sel.' .vb-spacer { height: '.$h.'px; }';
            if (!empty($style['height_tablet'])) $tablet[] = $sel.' .vb-spacer { height: '.max(4, (int) $style['height_tablet']).'px; }';
            if (!empty($style['height_mobile'])) $mobile[] = $sel.' .vb-spacer { height: '.max(4, (int) $style['height_mobile']).'px; }';
        }
    }

    private function compileBoxAndBorder(array $style, array $adv): array
    {
        $rules = [];
        $padUnit = $adv['padding']['unit'] ?? 'px';
        $unit = in_array($padUnit, ['px', 'rem', 'em', '%'], true) ? $padUnit : 'px';
        foreach (['padding', 'margin'] as $prop) {
            if (!empty($adv[$prop]) && is_array($adv[$prop])) {
                $t = $adv[$prop]['top'] ?? '';
                $r = $adv[$prop]['right'] ?? '';
                $b = $adv[$prop]['bottom'] ?? '';
                $l = $adv[$prop]['left'] ?? '';
                if ($t !== '' || $r !== '' || $b !== '' || $l !== '') {
                    $u = in_array($adv[$prop]['unit'] ?? $unit, ['px', 'rem', 'em', '%'], true) ? ($adv[$prop]['unit'] ?? $unit) : 'px';
                    $rules[] = sprintf(
                        '%s: %d%s %d%s %d%s %d%s;',
                        $prop,
                        (int) ($t === '' ? 0 : $t), $u,
                        (int) ($r === '' ? 0 : $r), $u,
                        (int) ($b === '' ? 0 : $b), $u,
                        (int) ($l === '' ? 0 : $l), $u
                    );
                }
            }
        }

        if (!empty($style['border_style']) && $style['border_style'] !== 'none') {
            $bs = HtmlSanitizer::sanitizeCssValue((string) $style['border_style']);
            $bw = (int) ($style['border_width'] ?? 1);
            $bc = HtmlSanitizer::sanitizeCssValue((string) ($style['border_color'] ?? '#e2e8f0')) ?: '#e2e8f0';
            $rules[] = "border: {$bw}px {$bs} {$bc};";
        }
        if (isset($style['border_radius']) && $style['border_radius'] !== '' && $style['border_radius'] !== '0px') {
            $br = is_numeric($style['border_radius']) ? $style['border_radius'].'px' : HtmlSanitizer::sanitizeCssValue((string) $style['border_radius']);
            if ($br) $rules[] = "border-radius: {$br};";
        }

        $shadow = $this->shadowCss((string) ($style['shadow'] ?? 'none'));
        if ($shadow !== '') {
            $rules[] = "box-shadow: {$shadow};";
        }

        return $rules;
    }

    public function shadowCss(string $preset): string
    {
        return match ($preset) {
            'sm' => '0 2px 8px rgba(15,23,42,0.06)',
            'md' => '0 10px 25px rgba(15,23,42,0.10)',
            'lg' => '0 22px 48px rgba(15,23,42,0.18)',
            default => '',
        };
    }

    public static function tiThemePresets(): array
    {
        $alabaster = [
            'bg' => '#f7f5f0',
            'card_bg' => '#ffffff',
            'text' => '#18181b',
            'muted' => '#6b6760',
            'border' => '#e5e0d8',
            'accent' => '#18181b',
            'btn_text' => '#f8f6f0',
            'chip_bg' => '#efece6',
            'input_bg' => '#ffffff',
            'shadow' => '0 10px 28px rgba(24,24,27,0.05)',
            'font' => 'Playfair Display',
            'radius' => '18',
        ];
        $atelier = [
            'bg' => '#0d0d10',
            'card_bg' => '#141418',
            'text' => '#f8f6f0',
            'muted' => '#9e9ea7',
            'border' => 'rgba(212,175,55,0.24)',
            'accent' => '#c9a646',
            'btn_text' => '#0d0d10',
            'chip_bg' => 'rgba(201,166,70,0.10)',
            'input_bg' => '#101014',
            'shadow' => '0 18px 40px rgba(0,0,0,0.42)',
            'font' => 'Cormorant Garamond',
            'radius' => '18',
        ];
        $noir = [
            'bg' => '#09090b',
            'card_bg' => '#111114',
            'text' => '#f4f4f5',
            'muted' => '#a1a1aa',
            'border' => 'rgba(255,255,255,0.10)',
            'accent' => '#f4f4f5',
            'btn_text' => '#09090b',
            'chip_bg' => 'rgba(255,255,255,0.07)',
            'input_bg' => '#151518',
            'shadow' => '0 18px 40px rgba(0,0,0,0.45)',
            'font' => 'Plus Jakarta Sans',
            'radius' => '18',
        ];
        $espresso = [
            'bg' => '#14110f',
            'card_bg' => '#1c1714',
            'text' => '#f5efe6',
            'muted' => '#b3a598',
            'border' => 'rgba(209,154,102,0.22)',
            'accent' => '#d19a66',
            'btn_text' => '#14110f',
            'chip_bg' => 'rgba(209,154,102,0.12)',
            'input_bg' => '#181411',
            'shadow' => '0 18px 38px rgba(0,0,0,0.40)',
            'font' => 'Lora',
            'radius' => '16',
        ];
        $kyoto = [
            'bg' => '#111614',
            'card_bg' => '#18201d',
            'text' => '#f2f4f0',
            'muted' => '#9ca8a1',
            'border' => 'rgba(143,179,140,0.22)',
            'accent' => '#9bb896',
            'btn_text' => '#111614',
            'chip_bg' => 'rgba(155,184,150,0.12)',
            'input_bg' => '#151c19',
            'shadow' => '0 16px 36px rgba(0,0,0,0.38)',
            'font' => 'Fraunces',
            'radius' => '16',
        ];
        $burgundy = [
            'bg' => '#140b0e',
            'card_bg' => '#1d1015',
            'text' => '#faf3ee',
            'muted' => '#baa3a7',
            'border' => 'rgba(229,193,155,0.24)',
            'accent' => '#e5c19b',
            'btn_text' => '#140b0e',
            'chip_bg' => 'rgba(229,193,155,0.11)',
            'input_bg' => '#180d11',
            'shadow' => '0 18px 40px rgba(0,0,0,0.45)',
            'font' => 'Cormorant Garamond',
            'radius' => '18',
        ];
        $botanicalSage = [
            'bg' => '#f4f2ec',
            'card_bg' => '#ffffff',
            'text' => '#1b2b23',
            'muted' => '#5b6b62',
            'border' => '#dce2db',
            'accent' => '#264234',
            'btn_text' => '#f4f2ec',
            'chip_bg' => '#e8ede7',
            'input_bg' => '#ffffff',
            'shadow' => '0 10px 26px rgba(27,43,35,0.06)',
            'font' => 'Fraunces',
            'radius' => '18',
        ];
        $terracotta = [
            'bg' => '#faf6f0',
            'card_bg' => '#ffffff',
            'text' => '#221c18',
            'muted' => '#786b62',
            'border' => '#eae0d5',
            'accent' => '#b4532a',
            'btn_text' => '#ffffff',
            'chip_bg' => '#f3ebe2',
            'input_bg' => '#ffffff',
            'shadow' => '0 10px 26px rgba(34,28,24,0.06)',
            'font' => 'DM Sans',
            'radius' => '18',
        ];

        return [
            'modern_light' => $alabaster,
            'atelier_gold' => $atelier,
            'noir' => $noir,
            'espresso' => $espresso,
            'kyoto_matcha' => $kyoto,
            'burgundy' => $burgundy,
            'botanical_sage' => $botanicalSage,
            'terracotta' => $terracotta,
            // Backwards-compatible aliases
            'mint_fresh' => $botanicalSage,
            'sunshine_pop' => $espresso,
            'nordic_cyan' => $alabaster,
            'crimson_deals' => $terracotta,
        ];
    }
}
