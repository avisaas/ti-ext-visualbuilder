<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\LangHelper;
use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class FooterTemplates
{
    public static function all(bool $isIt): array
    {
        return [
            array_merge(TF::meta('footer_3col', 'footer', '#c9a646'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ftr_1', 'cols-3', [
                            TF::col('col_ftr_1', 35, [
                                TF::widget('w_ftr_logo', 'site_logo', ['text_fallback' => $isIt ? 'ATELIER.' : 'ATELIER.'], ['text_color' => '#f8f6f0']),
                                TF::widget('w_ftr_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#9e9ea7', 'font_size' => '14']),
                                TF::widget('w_ftr_soc', 'social_links', [], ['bg_color' => 'rgba(201,166,70,0.10)', 'icon_color' => '#c9a646']),
                            ]),
                            TF::col('col_ftr_2', 30, [
                                TF::widget('w_ftr_h2', 'heading', ['text' => $isIt ? 'Esplora' : 'Explore', 'tag' => 'h5'], ['color' => '#c9a646', 'font_family' => 'Cormorant Garamond', 'font_size' => '20']),
                                TF::widget('w_ftr_nav', 'nav_menu', ['mode' => 'ti_nav', 'ti_menu_code' => 'footer-menu', 'orientation' => 'vertical'], ['align' => 'left', 'link_color' => '#d4d4d8']),
                            ]),
                            TF::col('col_ftr_3', 35, [
                                TF::widget('w_ftr_h3', 'heading', ['text' => $isIt ? 'Resta Aggiornato' : 'Private Dispatch', 'tag' => 'h5'], ['color' => '#c9a646', 'font_family' => 'Cormorant Garamond', 'font_size' => '20']),
                                TF::widget('w_ftr_news', 'ti_newsletter', [], ['theme_preset' => 'atelier_gold']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#0d0d10', 'color' => '#f8f6f0', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => 'rgba(212,175,55,0.20)'], ['padding' => TF::pad('52', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_minimal_light', 'footer', '#18181b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fml_1', 'cols-3', [
                            TF::col('col_fml_1', 35, [
                                TF::widget('w_fml_logo', 'site_logo', [], ['text_color' => '#18181b']),
                                TF::widget('w_fml_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#6b6760', 'font_size' => '14']),
                                TF::widget('w_fml_soc', 'social_links', [], ['bg_color' => '#efece6', 'icon_color' => '#18181b']),
                            ]),
                            TF::col('col_fml_2', 30, [
                                TF::widget('w_fml_h2', 'heading', ['text' => $isIt ? 'Navigazione' : 'Navigation', 'tag' => 'h5'], ['color' => '#18181b', 'font_family' => 'Playfair Display', 'font_size' => '19']),
                                TF::widget('w_fml_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['align' => 'left', 'link_color' => '#3f3f46']),
                            ]),
                            TF::col('col_fml_3', 35, [
                                TF::widget('w_fml_info', 'info_box', [], ['bg_color' => '#ffffff', 'text_color' => '#18181b', 'border_color' => '#e5e0d8']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f7f5f0', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e5e0d8'], ['padding' => TF::pad('48', '16', '42', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_marketplace_4col', 'footer', '#b4532a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fm4_main', 'cols-4', [
                            TF::col('col_fm4_1', 28, [
                                TF::widget('w_fm4_logo', 'site_logo', [], ['text_color' => '#221c18']),
                                TF::widget('w_fm4_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#786b62', 'font_size' => '14']),
                                TF::widget('w_fm4_soc', 'social_links', [], ['bg_color' => '#f3ebe2', 'icon_color' => '#b4532a']),
                            ]),
                            TF::col('col_fm4_2', 20, [
                                TF::widget('w_fm4_h2', 'heading', ['text' => $isIt ? 'Ordina Online' : 'Order Direct', 'tag' => 'h5'], ['color' => '#221c18', 'font_size' => '16']),
                                TF::widget('w_fm4_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#574c44', 'gap' => '10', 'font_size' => '14']),
                            ]),
                            TF::col('col_fm4_3', 24, [
                                TF::widget('w_fm4_info', 'info_box', [], ['bg_color' => '#ffffff', 'text_color' => '#221c18', 'border_color' => '#eae0d5']),
                            ]),
                            TF::col('col_fm4_4', 28, [
                                TF::widget('w_fm4_h4', 'heading', ['text' => $isIt ? 'Newsletter' : 'Updates', 'tag' => 'h5'], ['color' => '#221c18', 'font_size' => '16']),
                                TF::widget('w_fm4_news', 'ti_newsletter', [], ['theme_preset' => 'terracotta']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#faf6f0', 'color' => '#221c18'], ['padding' => TF::pad('48', '16', '24', '16')]),
                        TF::section('sec_fm4_pay', 'cols-1', [
                            TF::col('col_fm4_p', 100, [
                                TF::widget('w_fm4_pay', 'html', ['html' => TF::paymentStripHtml($isIt ? 'Checkout diretto SSL • Nessuna commissione' : 'Encrypted Direct Checkout • Zero Intermediaries', '#786b62')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('8', '16', '32', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_ubereats_noir_app', 'footer', '#f4f4f5'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fub_main', 'cols-3', [
                            TF::col('col_fub_1', 40, [
                                TF::widget('w_fub_logo', 'site_logo', [], ['text_color' => '#ffffff', 'font_size' => '24']),
                                TF::widget('w_fub_app', 'html', ['html' => TF::appBannerHtml(
                                    $isIt ? 'Esperienza Mobile Diretta' : 'Direct Kitchen Access',
                                    $isIt ? 'Ordina in un click con stato in tempo reale.' : '1-tap ordering and real-time kitchen prep.',
                                    '#111114',
                                    '#f4f4f5',
                                    '#f4f4f5',
                                    '#09090b'
                                )]),
                            ]),
                            TF::col('col_fub_2', 28, [
                                TF::widget('w_fub_h2', 'heading', ['text' => $isIt ? 'Esplora' : 'Explore', 'tag' => 'h5'], ['color' => '#f4f4f5', 'font_size' => '15']),
                                TF::widget('w_fub_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#a1a1aa', 'gap' => '12', 'font_size' => '14']),
                                TF::widget('w_fub_soc', 'social_links', [], ['bg_color' => '#18181b', 'icon_color' => '#f4f4f5']),
                            ]),
                            TF::col('col_fub_3', 32, [
                                TF::widget('w_fub_h3', 'heading', ['text' => $isIt ? 'Inviti & Menu' : 'Private Alerts', 'tag' => 'h5'], ['color' => '#f4f4f5', 'font_size' => '15']),
                                TF::widget('w_fub_news', 'ti_newsletter', [], ['theme_preset' => 'noir']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#f4f4f5', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => 'rgba(255,255,255,0.08)'], ['padding' => TF::pad('48', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_glovo_sunshine_wave', 'footer', '#d19a66'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fgl_main', 'cols-3', [
                            TF::col('col_fgl_1', 34, [
                                TF::widget('w_fgl_logo', 'site_logo', [], ['text_color' => '#f5efe6', 'font_size' => '23']),
                                TF::widget('w_fgl_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#b3a598', 'font_size' => '14']),
                                TF::widget('w_fgl_soc', 'social_links', [], ['bg_color' => 'rgba(209,154,102,0.14)', 'icon_color' => '#d19a66']),
                            ]),
                            TF::col('col_fgl_2', 30, [
                                TF::widget('w_fgl_h2', 'heading', ['text' => $isIt ? 'Link Utili' : 'Navigation', 'tag' => 'h5'], ['color' => '#d19a66', 'font_family' => 'Lora', 'font_size' => '18']),
                                TF::widget('w_fgl_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#f5efe6', 'gap' => '11']),
                            ]),
                            TF::col('col_fgl_3', 36, [
                                TF::widget('w_fgl_info', 'info_box', [], ['bg_color' => '#1c1714', 'text_color' => '#f5efe6', 'border_color' => 'rgba(209,154,102,0.22)']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '26px'], ['background_type' => 'color', 'background_color' => '#14110f', 'color' => '#f5efe6'], ['padding' => TF::pad('48', '16', '28', '16')]),
                        TF::section('sec_fgl_bot', 'cols-1', [
                            TF::col('col_fgl_bt', 100, [
                                TF::widget('w_fgl_pay', 'html', ['html' => TF::paymentStripHtml($isIt ? 'Servizio Diretto della Casa' : 'Official House Ordering', '#b3a598')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '10px'], ['background_type' => 'color', 'background_color' => '#14110f'], ['padding' => TF::pad('8', '16', '28', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_foodpanda_promo_dark', 'footer', '#e5c19b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ffp_main', 'cols-3', [
                            TF::col('col_ffp_1', 35, [
                                TF::widget('w_ffp_logo', 'site_logo', [], ['text_color' => '#faf3ee', 'font_size' => '22']),
                                TF::widget('w_ffp_txt', 'text', ['html' => '<p>'.e($isIt ? 'Cantina, cucina serale e ordini diretti a domicilio.' : 'Curated cellar, evening dining & direct delivery.').'</p>'], ['color' => '#baa3a7', 'font_size' => '14']),
                                TF::widget('w_ffp_soc', 'social_links', [], ['bg_color' => 'rgba(229,193,155,0.12)', 'icon_color' => '#e5c19b']),
                            ]),
                            TF::col('col_ffp_2', 28, [
                                TF::widget('w_ffp_h2', 'heading', ['text' => $isIt ? 'Il Ristorante' : 'The House', 'tag' => 'h5'], ['color' => '#e5c19b', 'font_family' => 'Cormorant Garamond', 'font_size' => '20']),
                                TF::widget('w_ffp_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#faf3ee', 'gap' => '11']),
                            ]),
                            TF::col('col_ffp_3', 37, [
                                TF::widget('w_ffp_h3', 'heading', ['text' => $isIt ? 'Serate Degustazione' : 'Tasting Invites', 'tag' => 'h5'], ['color' => '#e5c19b', 'font_family' => 'Cormorant Garamond', 'font_size' => '20']),
                                TF::widget('w_ffp_news', 'ti_newsletter', [], ['theme_preset' => 'burgundy']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '26px'], ['background_type' => 'color', 'background_color' => '#140b0e', 'color' => '#faf3ee'], ['padding' => TF::pad('48', '16', '42', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_atelier_gold_serif', 'footer', '#9bb896'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fat_main', 'cols-3', [
                            TF::col('col_fat_1', 35, [
                                TF::widget('w_fat_logo', 'site_logo', [], ['text_color' => '#f2f4f0', 'font_size' => '24']),
                                TF::widget('w_fat_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#9ca8a1', 'font_size' => '14']),
                                TF::widget('w_fat_soc', 'social_links', [], ['bg_color' => 'rgba(155,184,150,0.12)', 'icon_color' => '#9bb896']),
                            ]),
                            TF::col('col_fat_2', 30, [
                                TF::widget('w_fat_h2', 'heading', ['text' => $isIt ? 'Percorsi & Sala' : 'Dining & Hours', 'tag' => 'h4'], ['color' => '#9bb896', 'font_family' => 'Fraunces', 'font_size' => '21']),
                                TF::widget('w_fat_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#f2f4f0', 'gap' => '12']),
                            ]),
                            TF::col('col_fat_3', 35, [
                                TF::widget('w_fat_info', 'info_box', [], ['bg_color' => '#18201d', 'text_color' => '#f2f4f0', 'border_color' => 'rgba(143,179,140,0.22)']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#111614', 'color' => '#f2f4f0', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => 'rgba(143,179,140,0.20)'], ['padding' => TF::pad('48', '16', '42', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
