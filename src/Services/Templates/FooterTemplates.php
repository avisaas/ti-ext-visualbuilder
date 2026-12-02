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
            array_merge(TF::meta('footer_3col', 'footer', '#0f172a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ftr_1', 'cols-3', [
                            TF::col('col_ftr_1', 35, [
                                TF::widget('w_ftr_logo', 'site_logo', ['text_fallback' => $isIt ? 'Il Nostro Ristorante' : 'Our Restaurant'], ['text_color' => '#ffffff']),
                                TF::widget('w_ftr_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#cbd5e1', 'font_size' => '14']),
                                TF::widget('w_ftr_soc', 'social_links', [], ['bg_color' => 'rgba(255,255,255,0.1)', 'icon_color' => '#ffffff']),
                            ]),
                            TF::col('col_ftr_2', 30, [
                                TF::widget('w_ftr_h2', 'heading', ['text' => $isIt ? 'Link Utili' : 'Quick Links', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '18']),
                                TF::widget('w_ftr_nav', 'nav_menu', ['mode' => 'ti_nav', 'ti_menu_code' => 'footer-menu', 'orientation' => 'vertical'], ['align' => 'left', 'link_color' => '#cbd5e1']),
                            ]),
                            TF::col('col_ftr_3', 35, [
                                TF::widget('w_ftr_h3', 'heading', ['text' => $isIt ? 'Resta Aggiornato' : 'Stay Updated', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '18']),
                                TF::widget('w_ftr_news', 'ti_newsletter', [], ['theme_preset' => 'noir', 'accent_color' => '#ff4900', 'button_text_color' => '#ffffff', 'bg_color' => '#1e293b']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#e2e8f0'], ['padding' => TF::pad('48', '16', '40', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_minimal_light', 'footer', '#64748b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fml_1', 'cols-3', [
                            TF::col('col_fml_1', 35, [
                                TF::widget('w_fml_logo', 'site_logo', []),
                                TF::widget('w_fml_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['font_size' => '14']),
                                TF::widget('w_fml_soc', 'social_links', []),
                            ]),
                            TF::col('col_fml_2', 30, [
                                TF::widget('w_fml_h2', 'heading', ['text' => $isIt ? 'Navigazione' : 'Navigation', 'tag' => 'h5'], ['font_size' => '17']),
                                TF::widget('w_fml_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['align' => 'left']),
                            ]),
                            TF::col('col_fml_3', 35, [
                                TF::widget('w_fml_info', 'info_box', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f8fafc', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => TF::pad('40', '16', '36', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_marketplace_4col', 'footer', '#00ccbc'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fm4_main', 'cols-4', [
                            TF::col('col_fm4_1', 28, [
                                TF::widget('w_fm4_logo', 'site_logo', [], ['text_color' => '#00ccbc']),
                                TF::widget('w_fm4_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#cbd5e1', 'font_size' => '14']),
                                TF::widget('w_fm4_soc', 'social_links', [], ['bg_color' => '#1e293b', 'icon_color' => '#00ccbc']),
                            ]),
                            TF::col('col_fm4_2', 20, [
                                TF::widget('w_fm4_h2', 'heading', ['text' => $isIt ? 'Ordina Online' : 'Order Direct', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '16']),
                                TF::widget('w_fm4_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#cbd5e1', 'gap' => '10', 'font_size' => '14']),
                            ]),
                            TF::col('col_fm4_3', 24, [
                                TF::widget('w_fm4_info', 'info_box', [], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'border_color' => '#334155']),
                            ]),
                            TF::col('col_fm4_4', 28, [
                                TF::widget('w_fm4_h4', 'heading', ['text' => $isIt ? 'Offerte & Sconti' : 'Deals & Drops', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '16']),
                                TF::widget('w_fm4_news', 'ti_newsletter', [], ['theme_preset' => 'noir', 'accent_color' => '#00ccbc', 'button_text_color' => '#0f172a', 'bg_color' => '#1e293b', 'border_color' => '#334155']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#111827', 'color' => '#cbd5e1'], ['padding' => TF::pad('48', '16', '28', '16')]),
                        TF::section('sec_fm4_pay', 'cols-1', [
                            TF::col('col_fm4_p', 100, [
                                TF::widget('w_fm4_pay', 'html', ['html' => TF::paymentStripHtml($isIt ? 'Ordini sicuri SSL • Consegna Diretta senza intermediari' : 'SSL Encrypted Checkout • Official Direct Storefront', '#94a3b8')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#111827', 'color' => '#94a3b8'], ['padding' => TF::pad('8', '16', '32', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_ubereats_noir_app', 'footer', '#06c167'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fub_main', 'cols-3', [
                            TF::col('col_fub_1', 40, [
                                TF::widget('w_fub_logo', 'site_logo', [], ['text_color' => '#ffffff', 'font_size' => '24']),
                                TF::widget('w_fub_app', 'html', ['html' => TF::appBannerHtml(
                                    $isIt ? 'Ordina ovunque ti trovi' : 'Get food on the move',
                                    $isIt ? 'Salva i tuoi preferiti e monitora ogni consegna.' : 'Save favorites and track every kitchen drop.',
                                    '#141416',
                                    '#ffffff',
                                    '#06c167',
                                    '#09090b'
                                )]),
                            ]),
                            TF::col('col_fub_2', 28, [
                                TF::widget('w_fub_h2', 'heading', ['text' => $isIt ? 'Menu & Locali' : 'Explore Store', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '16']),
                                TF::widget('w_fub_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#d4d4d8', 'gap' => '12', 'font_size' => '14']),
                                TF::widget('w_fub_soc', 'social_links', [], ['bg_color' => '#27272a', 'icon_color' => '#06c167']),
                            ]),
                            TF::col('col_fub_3', 32, [
                                TF::widget('w_fub_h3', 'heading', ['text' => $isIt ? 'Novità & Coupon' : 'Secret Drop Alerts', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '16']),
                                TF::widget('w_fub_news', 'ti_newsletter', [], ['theme_preset' => 'noir']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#e4e4e7'], ['padding' => TF::pad('48', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_glovo_sunshine_wave', 'footer', '#ffc244'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fgl_main', 'cols-3', [
                            TF::col('col_fgl_1', 34, [
                                TF::widget('w_fgl_logo', 'site_logo', [], ['text_color' => '#ffc244', 'font_size' => '23']),
                                TF::widget('w_fgl_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#e5e7eb', 'font_size' => '14']),
                                TF::widget('w_fgl_soc', 'social_links', [], ['bg_color' => '#ffc244', 'icon_color' => '#1d1d1f']),
                            ]),
                            TF::col('col_fgl_2', 30, [
                                TF::widget('w_fgl_h2', 'heading', ['text' => $isIt ? 'Scopri di più' : 'Discover More', 'tag' => 'h5'], ['color' => '#ffc244', 'font_size' => '16']),
                                TF::widget('w_fgl_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#f3f4f6', 'gap' => '11']),
                            ]),
                            TF::col('col_fgl_3', 36, [
                                TF::widget('w_fgl_info', 'info_box', [], ['bg_color' => '#26262a', 'text_color' => '#f9fafb', 'border_color' => '#3f3f46']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '26px'], ['background_type' => 'color', 'background_color' => '#1d1d1f', 'color' => '#f9fafb'], ['padding' => TF::pad('48', '16', '28', '16')]),
                        TF::section('sec_fgl_bot', 'cols-1', [
                            TF::col('col_fgl_bt', 100, [
                                TF::widget('w_fgl_pay', 'html', ['html' => TF::paymentStripHtml($isIt ? 'Pagamenti rapidi alla consegna o online' : 'Fast payment at the door or online', '#d4d4d8')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '10px'], ['background_type' => 'color', 'background_color' => '#1d1d1f'], ['padding' => TF::pad('8', '16', '28', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_foodpanda_promo_dark', 'footer', '#d70f64'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ffp_main', 'cols-3', [
                            TF::col('col_ffp_1', 35, [
                                TF::widget('w_ffp_logo', 'site_logo', [], ['text_color' => '#f472b6', 'font_size' => '22']),
                                TF::widget('w_ffp_txt', 'text', ['html' => '<p>'.e($isIt ? 'Voucher settimanali, piatti espressi e consegna tracciata.' : 'Weekly vouchers, sizzling dishes, and direct delivery.').'</p>'], ['color' => '#fbcfe8', 'font_size' => '14']),
                                TF::widget('w_ffp_soc', 'social_links', [], ['bg_color' => '#d70f64', 'icon_color' => '#ffffff']),
                            ]),
                            TF::col('col_ffp_2', 28, [
                                TF::widget('w_ffp_h2', 'heading', ['text' => $isIt ? 'Link Rapidi' : 'Quick Links', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '17']),
                                TF::widget('w_ffp_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#fbcfe8', 'gap' => '11']),
                            ]),
                            TF::col('col_ffp_3', 37, [
                                TF::widget('w_ffp_h3', 'heading', ['text' => $isIt ? 'Ricevi Codici Sconto!' : 'Unlock Secret Coupons!', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '17']),
                                TF::widget('w_ffp_news', 'ti_newsletter', [], ['theme_preset' => 'noir', 'accent_color' => '#d70f64', 'button_text_color' => '#ffffff', 'bg_color' => '#3b0724', 'border_color' => '#d70f64']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '26px'], ['background_type' => 'color', 'background_color' => '#1f0b16', 'color' => '#fdf2f8'], ['padding' => TF::pad('48', '16', '42', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('footer_atelier_gold_serif', 'footer', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fat_main', 'cols-3', [
                            TF::col('col_fat_1', 35, [
                                TF::widget('w_fat_logo', 'site_logo', [], ['text_color' => '#e6c387', 'font_size' => '24']),
                                TF::widget('w_fat_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#e2d2be', 'font_size' => '14']),
                                TF::widget('w_fat_soc', 'social_links', [], ['bg_color' => 'rgba(230,195,135,0.12)', 'icon_color' => '#e6c387']),
                            ]),
                            TF::col('col_fat_2', 30, [
                                TF::widget('w_fat_h2', 'heading', ['text' => $isIt ? 'Percorsi & Sala' : 'Dining & Hours', 'tag' => 'h4'], ['color' => '#e6c387', 'font_family' => 'Cormorant Garamond', 'font_size' => '22']),
                                TF::widget('w_fat_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['link_color' => '#fcf2e4', 'gap' => '12']),
                            ]),
                            TF::col('col_fat_3', 35, [
                                TF::widget('w_fat_info', 'info_box', [], ['bg_color' => '#180e0e', 'text_color' => '#e2d2be', 'border_color' => '#cfa96c58']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#100b09', 'color' => '#fcf2e4', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#cfa96c58'], ['padding' => TF::pad('48', '16', '42', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
