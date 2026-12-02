<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\LangHelper;
use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class HeaderTemplates
{
    public static function all(bool $isIt): array
    {
        return [
            array_merge(TF::meta('header_atelier_floating', 'header', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hat_1', 'center-focus', [
                            TF::col('col_hat_1', 20, [TF::widget('w_hat_logo', 'site_logo', [], ['text_color' => '#fcf2e4', 'font_size' => '20'])], ['vertical_align' => 'center']),
                            TF::col('col_hat_2', 60, [TF::widget('w_hat_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#e2d2be', 'gap' => '34', 'font_size' => '13', 'font_weight' => '500'])], ['vertical_align' => 'center']),
                            TF::col('col_hat_3', 20, [TF::widget('w_hat_cta', 'button', ['text' => ($isIt ? 'Prenota' : 'Reserve').' ↗', 'url' => '/reservation'], ['align' => 'right', 'bg_color' => 'transparent', 'text_color' => '#e6c387', 'border_color' => '#cfa96c58', 'border_width' => '1', 'border_radius' => '4', 'padding_y' => '9', 'padding_x' => '18', 'font_size' => '13'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#100b09', 'color' => '#fcf2e4', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#cfa96c58'], ['padding' => TF::pad('14', '20', '14', '20'), 'css_class' => 'vb-atelier-nav']),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_frosted_glass', 'header', '#0ea5e9'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hfg_1', 'center-focus', [
                            TF::col('col_hfg_1', 22, [TF::widget('w_hfg_logo', 'site_logo', [], ['text_color' => '#0f172a', 'height' => '44'])], ['vertical_align' => 'center']),
                            TF::col('col_hfg_2', 56, [TF::widget('w_hfg_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#0f172a', 'gap' => '18', 'font_size' => '15', 'font_weight' => '500'])], ['vertical_align' => 'center']),
                            TF::col('col_hfg_3', 22, [TF::widget('w_hfg_cta', 'button', ['text' => $isIt ? 'Ordina →' : 'Order Now →', 'url' => '/local/menus'], ['align' => 'right', 'border_radius' => '10', 'padding_y' => '10', 'padding_x' => '18', 'font_size' => '14'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => 'rgba(255, 255, 255, 0.88)', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => TF::pad('12', '16', '12', '16'), 'css_class' => 'vb-glass-nav']),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_clean', 'header', '#6366f1'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hdr_1', 'center-focus', [
                            TF::col('col_hdr_1', 25, [TF::widget('w_hdr_logo', 'site_logo', [])], ['vertical_align' => 'center']),
                            TF::col('col_hdr_2', 55, [TF::widget('w_hdr_nav', 'nav_menu', ['mode' => 'ti_nav', 'ti_menu_code' => 'main-menu'], ['align' => 'center'])], ['vertical_align' => 'center']),
                            TF::col('col_hdr_3', 20, [TF::widget('w_hdr_cta', 'button', ['text' => $isIt ? 'Ordina Ora' : 'Order Now', 'url' => '/local/menus'], ['align' => 'right', 'padding_y' => '9', 'padding_x' => '18'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#ffffff', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => TF::pad('12', '16', '12', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_dark_luxury', 'header', '#142923'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hdl_hdr', 'center-focus', [
                            TF::col('col_hdl_h1', 25, [TF::widget('w_hdl_hlogo', 'site_logo', [], ['text_color' => '#ffffff'])], ['vertical_align' => 'center']),
                            TF::col('col_hdl_h2', 55, [TF::widget('w_hdl_hnav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#f8fafc'])], ['vertical_align' => 'center']),
                            TF::col('col_hdl_h3', 20, [TF::widget('w_hdl_hcta', 'button', ['text' => $isIt ? 'Prenota Tavolo' : 'Book a Table', 'url' => '/reservation'], ['align' => 'right', 'bg_color' => '#efd18f', 'text_color' => '#142923', 'padding_y' => '9', 'padding_x' => '18'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#142923', 'color' => '#ffffff'], ['padding' => TF::pad('14', '16', '14', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_deliveroo_mint', 'header', '#00ccbc'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hdlv_1', 'center-focus', [
                            TF::col('col_hdlv_1', 24, [TF::widget('w_hdlv_logo', 'site_logo', [], ['text_color' => '#00a396', 'font_size' => '22'])], ['vertical_align' => 'center']),
                            TF::col('col_hdlv_2', 52, [TF::widget('w_hdlv_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#2e3333', 'gap' => '24', 'font_size' => '15', 'font_weight' => '600'])], ['vertical_align' => 'center']),
                            TF::col('col_hdlv_3', 24, [TF::widget('w_hdlv_cta', 'button', ['text' => $isIt ? 'Ordina dal Menu' : 'Order Menu', 'url' => '/local/menus', 'icon' => 'fa fa-shopping-bag'], ['align' => 'right', 'bg_color' => '#00ccbc', 'text_color' => '#142322', 'border_radius' => '999', 'padding_y' => '10', 'padding_x' => '20', 'font_size' => '14', 'font_weight' => '700'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '14px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#ffffff', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => TF::pad('12', '16', '12', '16'), 'css_class' => 'vb-glass-nav']),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_glovo_sunshine_pill', 'header', '#ffc244'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hglv_1', 'center-focus', [
                            TF::col('col_hglv_1', 24, [TF::widget('w_hglv_logo', 'site_logo', [], ['text_color' => '#1d1d1f', 'font_size' => '22'])], ['vertical_align' => 'center']),
                            TF::col('col_hglv_2', 52, [TF::widget('w_hglv_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#1d1d1f', 'gap' => '22', 'font_size' => '15', 'font_weight' => '600'])], ['vertical_align' => 'center']),
                            TF::col('col_hglv_3', 24, [TF::widget('w_hglv_cta', 'button', ['text' => $isIt ? 'Inizia Ordine' : 'Start Order', 'url' => '/local/menus'], ['align' => 'right', 'bg_color' => '#00a082', 'text_color' => '#ffffff', 'border_radius' => '999', 'padding_y' => '10', 'padding_x' => '22', 'font_size' => '14', 'font_weight' => '700'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '14px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#ffc244', 'color' => '#1d1d1f'], ['padding' => TF::pad('12', '16', '12', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_ubereats_noir_bar', 'header', '#06c167'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hub_1', 'center-focus', [
                            TF::col('col_hub_1', 24, [TF::widget('w_hub_logo', 'site_logo', [], ['text_color' => '#ffffff', 'font_size' => '21'])], ['vertical_align' => 'center']),
                            TF::col('col_hub_2', 52, [TF::widget('w_hub_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#e4e4e7', 'gap' => '26', 'font_size' => '14', 'font_weight' => '500'])], ['vertical_align' => 'center']),
                            TF::col('col_hub_3', 24, [TF::widget('w_hub_cta', 'button', ['text' => $isIt ? 'Carrello & Menu' : 'Order Now', 'url' => '/local/menus', 'icon' => 'fa fa-shopping-cart'], ['align' => 'right', 'bg_color' => '#06c167', 'text_color' => '#09090b', 'border_radius' => '999', 'padding_y' => '10', 'padding_x' => '20', 'font_size' => '14', 'font_weight' => '700'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '14px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#ffffff', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#27272a'], ['padding' => TF::pad('13', '16', '13', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('header_wolt_cyan_compact', 'header', '#009de0'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hwl_1', 'center-focus', [
                            TF::col('col_hwl_1', 24, [TF::widget('w_hwl_logo', 'site_logo', [], ['text_color' => '#009de0', 'font_size' => '22'])], ['vertical_align' => 'center']),
                            TF::col('col_hwl_2', 52, [TF::widget('w_hwl_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#0f172a', 'gap' => '22', 'font_size' => '14', 'font_weight' => '600'])], ['vertical_align' => 'center']),
                            TF::col('col_hwl_3', 24, [TF::widget('w_hwl_cta', 'button', ['text' => $isIt ? 'Sfoglia Menu' : 'Browse Menu', 'url' => '/local/menus'], ['align' => 'right', 'bg_color' => '#009de0', 'text_color' => '#ffffff', 'border_radius' => '12', 'padding_y' => '10', 'padding_x' => '20', 'font_size' => '14', 'font_weight' => '700'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '14px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => 'rgba(255, 255, 255, 0.92)', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#bae6fd'], ['padding' => TF::pad('12', '16', '12', '16'), 'css_class' => 'vb-glass-nav']),
                    ],
                ],
            ]),
        ];
    }
}
