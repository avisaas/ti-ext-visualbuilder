<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\LangHelper;
use RossiniPaolo\VisualBuilder\Services\WidgetCatalog;

class TemplateFactory
{
    public static function meta(string $id, string $category, string $accent): array
    {
        return [
            'id' => $id,
            'name' => LangHelper::t("templates.{$id}.name"),
            'category' => $category,
            'badge' => LangHelper::t("templates.{$id}.badge"),
            'accent' => $accent,
            'description' => LangHelper::t("templates.{$id}.desc"),
        ];
    }

    public static function pad(string $t, string $r, string $b, string $l): array
    {
        return ['top' => $t, 'right' => $r, 'bottom' => $b, 'left' => $l, 'unit' => 'px'];
    }

    public static function section(
        string $id,
        string $layout,
        array $columns,
        array $settings = [],
        array $style = [],
        array $advanced = []
    ): array {
        return [
            'id' => $id,
            'layout' => $layout,
            'settings' => array_merge([
                'container' => 'boxed',
                'max_width' => '',
                'gap' => '20px',
                'align_items' => 'stretch',
            ], $settings),
            'style' => array_merge([
                'background_type' => 'none',
                'background_color' => '',
                'border_style' => 'none',
                'border_width' => '0',
                'border_color' => '#e2e8f0',
                'border_radius' => '0px',
                'shadow' => 'none',
            ], $style),
            'advanced' => array_merge(WidgetCatalog::defaultAdvanced(), $advanced),
            'columns' => $columns,
        ];
    }

    public static function col(string $id, float $width, array $widgets, array $settings = [], array $style = [], array $advanced = []): array
    {
        return [
            'id' => $id,
            'width' => $width,
            'settings' => array_merge(['vertical_align' => 'flex-start'], $settings),
            'style' => array_merge([
                'background_color' => '',
                'border_style' => 'none',
                'border_width' => '0',
                'border_color' => '#e2e8f0',
                'border_radius' => '0px',
                'shadow' => 'none',
            ], $style),
            'advanced' => array_merge(WidgetCatalog::defaultAdvanced(), $advanced),
            'widgets' => $widgets,
        ];
    }

    public static function widget(string $id, string $type, array $content = [], array $style = [], array $advanced = []): array
    {
        $catalog = WidgetCatalog::widgets();
        $defs = $catalog[$type]['defaults'] ?? [
            'content' => [],
            'style' => [],
            'advanced' => WidgetCatalog::defaultAdvanced(),
        ];

        return [
            'id' => $id,
            'type' => $type,
            'content' => array_merge($defs['content'], $content),
            'style' => array_merge($defs['style'], $style),
            'advanced' => array_merge($defs['advanced'], $advanced),
        ];
    }

    public static function cuisineStripHtml(array $pills, bool $dark = false, string $borderColor = '#e2e8f0'): string
    {
        $cls = $dark ? 'vb-cat-pill is-dark' : 'vb-cat-pill';
        $items = '';
        foreach ($pills as $p) {
            $url = e((string) ($p['url'] ?? '/local/menus'));
            $icon = e((string) ($p['icon'] ?? '🍽️'));
            $label = e((string) ($p['label'] ?? 'Menu'));
            $style = $dark ? '' : ' style="border-color:'.e($borderColor).'"';
            $items .= '<a href="'.$url.'" class="'.$cls.'"'.$style.'><span>'.$icon.'</span><span>'.$label.'</span></a>';
        }

        return '<div class="vb-cat-strip">'.$items.'</div>';
    }

    public static function statStripHtml(array $stats, string $bg = '#ffffff', string $text = '#0f172a', string $accent = '#ff4900', string $border = '#e2e8f0'): string
    {
        $cards = '';
        foreach ($stats as $s) {
            $cards .= '<div class="vb-stat-card" style="background:'.e($bg).';color:'.e($text).';border-color:'.e($border).'">'
                .'<span class="vb-stat-val" style="color:'.e($accent).'">'.e((string) ($s['val'] ?? '')).'</span>'
                .'<span class="vb-stat-label">'.e((string) ($s['label'] ?? '')).'</span>'
                .'</div>';
        }

        return '<div class="vb-stat-strip">'.$cards.'</div>';
    }

    public static function stepCardHtml(string $num, string $title, string $desc, string $bg = '#ffffff', string $text = '#0f172a', string $badgeBg = '#e0f2fe', string $badgeColor = '#0284c7', string $border = '#e2e8f0'): string
    {
        return '<div class="vb-step-card vb-tilt-card vb-reveal" style="background:'.e($bg).';color:'.e($text).';border-color:'.e($border).'">'
            .'<span class="vb-step-num" style="background:'.e($badgeBg).';color:'.e($badgeColor).'">'.e($num).'</span>'
            .'<h4 style="margin:0;font-size:1.1rem;font-weight:700">'.e($title).'</h4>'
            .'<p style="margin:0;font-size:0.93rem;opacity:0.84;line-height:1.55">'.e($desc).'</p>'
            .'</div>';
    }

    public static function appBannerHtml(string $title, string $subtitle, string $bg = '#111827', string $text = '#ffffff', string $btnBg = '#ffffff', string $btnColor = '#111827', string $appUrl = '/local/menus'): string
    {
        $u = e($appUrl);

        return '<div class="vb-app-banner" style="background:'.e($bg).';color:'.e($text).'">'
            .'<div class="vb-app-copy"><h3>'.e($title).'</h3><p>'.e($subtitle).'</p></div>'
            .'<div class="vb-app-badges">'
            .'<a href="'.$u.'" class="vb-store-btn" style="background:'.e($btnBg).';color:'.e($btnColor).'"><i class="fab fa-apple"></i><span>App Store</span></a>'
            .'<a href="'.$u.'" class="vb-store-btn" style="background:'.e($btnBg).';color:'.e($btnColor).'"><i class="fab fa-google-play"></i><span>Google Play</span></a>'
            .'</div></div>';
    }

    public static function paymentStripHtml(string $copyright, string $textColor = '#cbd5e1'): string
    {
        return '<div class="vb-footer-pay" style="color:'.e($textColor).'">'
            .'<span>'.e($copyright).'</span>'
            .'<div class="vb-pay-chips">'
            .'<span class="vb-pay-chip"><i class="fab fa-cc-visa"></i> Visa</span>'
            .'<span class="vb-pay-chip"><i class="fab fa-cc-mastercard"></i> Mastercard</span>'
            .'<span class="vb-pay-chip"><i class="fab fa-apple-pay"></i> Apple Pay</span>'
            .'<span class="vb-pay-chip"><i class="fab fa-google-pay"></i> Google Pay</span>'
            .'</div></div>';
    }

    public static function progressStepsHtml(array $steps): string
    {
        $out = '';
        foreach ($steps as $step) {
            $bg = e((string) ($step['bg'] ?? '#f1f5f9'));
            $tc = e((string) ($step['color'] ?? '#0f172a'));
            $lbl = e((string) ($step['label'] ?? ''));
            $out .= '<span class="vb-progress-step" style="background:'.$bg.';color:'.$tc.'">'.$lbl.'</span>';
        }

        return '<div class="vb-progress-steps">'.$out.'</div>';
    }

    public static function navShellHtml(
        string $variant,
        bool $isIt,
        string $brand = 'ATELIER',
        string $statusText = ''
    ): string {
        $status = $statusText !== '' ? $statusText : ($isIt ? 'Aperto Stasera' : 'Open Tonight');
        $mHome = 'Home';
        $mMenu = $isIt ? 'Il Menu' : 'The Menu';
        $mStory = $isIt ? 'La Storia' : 'Our Story';
        $mContact = $isIt ? 'Contatti' : 'Contact';
        $mAcc = 'Account';
        $mCart = $isIt ? 'Carrello' : 'Cart';
        $mCta = $isIt ? 'Prenota un Tavolo' : 'Reserve a Table';

        return '<div class="vb-nav-shell vb-nav-shell--'.e($variant).'">'
            .'<div class="vb-nav-s-left">'
            .'<a href="/" class="vb-nav-s-logo">'.e($brand).'<span>.</span></a>'
            .'<span class="vb-nav-s-status"><span class="vb-nav-s-dot"></span>'.e($status).'</span>'
            .'</div>'
            .'<div class="vb-nav-s-center">'
            .'<a href="/" class="vb-nav-s-link is-active">'.e($mHome).'</a>'
            .'<a href="/default/menus" class="vb-nav-s-link">'.e($mMenu).'</a>'
            .'<a href="/about-us" class="vb-nav-s-link">'.e($mStory).'</a>'
            .'<a href="/contact" class="vb-nav-s-link">'.e($mContact).'</a>'
            .'</div>'
            .'<div class="vb-nav-s-right">'
            .'<a href="/account" class="vb-nav-s-util">'.e($mAcc).'</a>'
            .'<span class="vb-nav-s-sep">/</span>'
            .'<a href="/cart" class="vb-nav-s-util">'.e($mCart).' <span class="vb-nav-s-badge">0</span></a>'
            .'<a href="/default/reservation" class="vb-nav-s-cta">'.e($mCta).'</a>'
            .'</div>'
            .'</div>';
    }
}
