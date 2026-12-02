<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class MenuTemplates
{
    public static function all(bool $isIt): array
    {
        return [
            // Gemini — Editorial Alabaster 2-Col Menu
            array_merge(TF::meta('menus_classic_2col', 'menu', '#18181b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mn_top', 'sidebar-right', [
                            TF::col('col_mn_tl', 66.667, [TF::widget('w_mn_lh', 'ti_local_header', [], ['theme_preset' => 'modern_light'])]),
                            TF::col('col_mn_tr', 33.333, [TF::widget('w_mn_ff', 'ti_fulfillment', [], ['theme_preset' => 'modern_light'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '20px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_mn_cats', 'cols-1', [
                            TF::col('col_mn_c', 100, [TF::widget('w_mn_cat', 'ti_category_list', [], ['theme_preset' => 'modern_light', 'category_style' => 'underline'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('8', '16', '12', '16')]),
                        TF::section('sec_mn_body', 'narrow-right', [
                            TF::col('col_mn_items', 70, [TF::widget('w_mn_list', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => false], ['theme_preset' => 'modern_light', 'menu_columns' => '2'])]),
                            TF::col('col_mn_cart', 30, [TF::widget('w_mn_cart', 'ti_cart_box', [], ['theme_preset' => 'modern_light'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('20', '16', '52', '16')]),
                    ],
                ],
            ]),

            // Auriga — Alabaster + Hairline Voucher Strip
            array_merge(TF::meta('menus_promo_showcase', 'menu', '#c9a646'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mp_ban', 'cols-1', [
                            TF::col('col_mp_b', 100, [
                                TF::widget('w_mp_ban', 'promo_banner', [
                                    'title' => $isIt ? 'Ordina Direttamente Online: Consegna Omaggio da €35' : 'Order Direct: Complimentary Delivery Over $35',
                                    'subtitle' => $isIt ? 'Nessuna commissione di servizio, prezzi ufficiali della cucina.' : 'Zero marketplace surcharges, official kitchen pricing.',
                                    'coupon_code' => 'ATELIER10',
                                    'button_text' => '',
                                ], ['bg_color' => '#0d0d10', 'text_color' => '#f8f6f0', 'border_radius' => '20']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('24', '16', '12', '16')]),
                        TF::section('sec_mp_head', 'sidebar-right', [
                            TF::col('col_mp_hl', 66.667, [TF::widget('w_mp_lh', 'ti_local_header', [], ['theme_preset' => 'modern_light', 'accent_color' => '#9a7826'])]),
                            TF::col('col_mp_hr', 33.333, [TF::widget('w_mp_ff', 'ti_fulfillment', [], ['theme_preset' => 'modern_light', 'accent_color' => '#9a7826'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('12', '16', '12', '16')]),
                        TF::section('sec_mp_cats', 'cols-1', [
                            TF::col('col_mp_c', 100, [TF::widget('w_mp_cat', 'ti_category_list', [], ['theme_preset' => 'modern_light', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('8', '16', '12', '16')]),
                        TF::section('sec_mp_body', 'narrow-right', [
                            TF::col('col_mp_items', 70, [TF::widget('w_mp_list', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'modern_light', 'menu_columns' => '2'])]),
                            TF::col('col_mp_cart', 30, [TF::widget('w_mp_cart', 'ti_cart_box', [], ['theme_preset' => 'modern_light'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('20', '16', '52', '16')]),
                    ],
                ],
            ]),

            // Mirach — Limestone & Deep Sage Menu
            array_merge(TF::meta('menus_deliveroo_storefront', 'menu', '#264234'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mdl_top', 'sidebar-right', [
                            TF::col('col_mdl_lh', 68, [TF::widget('w_mdl_lh', 'ti_local_header', [], ['theme_preset' => 'botanical_sage'])]),
                            TF::col('col_mdl_ff', 32, [TF::widget('w_mdl_ff', 'ti_fulfillment', ['wrapper_title' => $isIt ? 'Modalità' : 'Fulfillment'], ['theme_preset' => 'botanical_sage'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('24', '16', '16', '16')]),
                        TF::section('sec_mdl_cat', 'cols-1', [
                            TF::col('col_mdl_c', 100, [TF::widget('w_mdl_cat', 'ti_category_list', [], ['theme_preset' => 'botanical_sage', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('8', '16', '12', '16')]),
                        TF::section('sec_mdl_body', 'narrow-right', [
                            TF::col('col_mdl_items', 70, [TF::widget('w_mdl_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'botanical_sage', 'menu_columns' => '2'])]),
                            TF::col('col_mdl_cart', 30, [TF::widget('w_mdl_cart', 'ti_cart_box', ['wrapper_title' => $isIt ? 'Il tuo Ordine' : 'Your Order'], ['theme_preset' => 'botanical_sage'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('20', '16', '52', '16')]),
                    ],
                ],
            ]),

            // Draco — Obsidian Noir Minimal Menu
            array_merge(TF::meta('menus_ubereats_dark_menu', 'menu', '#f4f4f5'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mub_top', 'sidebar-right', [
                            TF::col('col_mub_lh', 66, [TF::widget('w_mub_lh', 'ti_local_header', [], ['theme_preset' => 'noir'])]),
                            TF::col('col_mub_ff', 34, [TF::widget('w_mub_ff', 'ti_fulfillment', [], ['theme_preset' => 'noir'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#f4f4f5'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_mub_cats', 'cols-1', [
                            TF::col('col_mub_c', 100, [TF::widget('w_mub_cat', 'ti_category_list', [], ['theme_preset' => 'noir', 'category_style' => 'chips'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#f4f4f5'], ['padding' => TF::pad('8', '16', '14', '16')]),
                        TF::section('sec_mub_body', 'narrow-right', [
                            TF::col('col_mub_items', 70, [TF::widget('w_mub_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'noir', 'menu_columns' => '2'])]),
                            TF::col('col_mub_cart', 30, [TF::widget('w_mub_cart', 'ti_cart_box', [], ['theme_preset' => 'noir'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#f4f4f5'], ['padding' => TF::pad('16', '16', '56', '16')]),
                    ],
                ],
            ]),

            // Cygnus — Smoked Espresso & Copper 3-Col Gallery
            array_merge(TF::meta('menus_wolt_grid_express', 'menu', '#d19a66'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mwl_top', 'sidebar-right', [
                            TF::col('col_mwl_lh', 68, [TF::widget('w_mwl_lh', 'ti_local_header', [], ['theme_preset' => 'espresso'])]),
                            TF::col('col_mwl_ff', 32, [TF::widget('w_mwl_ff', 'ti_fulfillment', [], ['theme_preset' => 'espresso'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#14110f', 'color' => '#f5efe6'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_mwl_cat', 'cols-1', [
                            TF::col('col_mwl_c', 100, [TF::widget('w_mwl_cat', 'ti_category_list', [], ['theme_preset' => 'espresso', 'category_style' => 'underline'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#14110f'], ['padding' => TF::pad('8', '16', '14', '16')]),
                        TF::section('sec_mwl_body', 'narrow-right', [
                            TF::col('col_mwl_items', 70, [TF::widget('w_mwl_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'espresso', 'menu_columns' => '3'])]),
                            TF::col('col_mwl_cart', 30, [TF::widget('w_mwl_cart', 'ti_cart_box', [], ['theme_preset' => 'espresso'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#14110f', 'color' => '#f5efe6'], ['padding' => TF::pad('16', '16', '56', '16')]),
                    ],
                ],
            ]),

            // Pavo — Velvet Burgundy & Champagne Tasting Menu
            array_merge(TF::meta('menus_foodpanda_deals_hub', 'menu', '#e5c19b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mfp_top', 'sidebar-right', [
                            TF::col('col_mfp_lh', 66.667, [TF::widget('w_mfp_lh', 'ti_local_header', [], ['theme_preset' => 'burgundy'])]),
                            TF::col('col_mfp_ff', 33.333, [TF::widget('w_mfp_ff', 'ti_fulfillment', [], ['theme_preset' => 'burgundy'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#140b0e', 'color' => '#faf3ee'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_mfp_cat', 'cols-1', [
                            TF::col('col_mfp_c', 100, [TF::widget('w_mfp_cat', 'ti_category_list', [], ['theme_preset' => 'burgundy', 'category_style' => 'underline'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#140b0e'], ['padding' => TF::pad('8', '16', '14', '16')]),
                        TF::section('sec_mfp_body', 'narrow-right', [
                            TF::col('col_mfp_items', 70, [TF::widget('w_mfp_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'burgundy', 'menu_columns' => '2'])]),
                            TF::col('col_mfp_cart', 30, [TF::widget('w_mfp_cart', 'ti_cart_box', [], ['theme_preset' => 'burgundy'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#140b0e', 'color' => '#faf3ee'], ['padding' => TF::pad('16', '16', '56', '16')]),
                    ],
                ],
            ]),

            // Solis — Warm Stone & Terracotta Bistro Menu
            array_merge(TF::meta('menus_glovo_playful_grid', 'menu', '#b4532a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mgl_top', 'sidebar-right', [
                            TF::col('col_mgl_lh', 66.667, [TF::widget('w_mgl_lh', 'ti_local_header', [], ['theme_preset' => 'terracotta'])]),
                            TF::col('col_mgl_ff', 33.333, [TF::widget('w_mgl_ff', 'ti_fulfillment', [], ['theme_preset' => 'terracotta'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_mgl_cat', 'cols-1', [
                            TF::col('col_mgl_c', 100, [TF::widget('w_mgl_cat', 'ti_category_list', [], ['theme_preset' => 'terracotta', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('8', '16', '12', '16')]),
                        TF::section('sec_mgl_body', 'narrow-right', [
                            TF::col('col_mgl_items', 70, [TF::widget('w_mgl_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'terracotta', 'menu_columns' => '2'])]),
                            TF::col('col_mgl_cart', 30, [TF::widget('w_mgl_cart', 'ti_cart_box', [], ['theme_preset' => 'terracotta'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('20', '16', '52', '16')]),
                    ],
                ],
            ]),

            // Aquila — Atelier Obsidian & Antique Gold Fine Dining List (matches navbar.txt!)
            array_merge(TF::meta('menus_atelier_omakase', 'menu', '#c9a646'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mat_ban', 'cols-1', [
                            TF::col('col_mat_h', 100, [
                                TF::widget('w_mat_head', 'heading', ['kicker' => $isIt ? 'La Carta • Cucina Stagionale' : 'La Carte • Seasonal Tasting', 'text' => $isIt ? 'Selezioni dello Chef' : 'Chef Curated Menu', 'tag' => 'h1'], ['align' => 'center', 'color' => '#f8f6f0', 'kicker_color' => '#c9a646', 'font_family' => 'Cormorant Garamond', 'font_size' => '52', 'font_size_tablet' => '40', 'font_size_mobile' => '32']),
                                TF::widget('w_mat_ff', 'ti_fulfillment', [], ['theme_preset' => 'atelier_gold']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '14px'], ['background_type' => 'color', 'background_color' => '#0d0d10', 'color' => '#f8f6f0'], ['padding' => TF::pad('32', '16', '20', '16')]),
                        TF::section('sec_mat_cat', 'cols-1', [
                            TF::col('col_mat_c', 100, [TF::widget('w_mat_cat', 'ti_category_list', [], ['theme_preset' => 'atelier_gold', 'category_style' => 'underline'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#0d0d10'], ['padding' => TF::pad('8', '16', '16', '16')]),
                        TF::section('sec_mat_body', 'narrow-right', [
                            TF::col('col_mat_items', 70, [TF::widget('w_mat_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'atelier_gold', 'menu_columns' => '1'])]),
                            TF::col('col_mat_cart', 30, [TF::widget('w_mat_cart', 'ti_cart_box', [], ['theme_preset' => 'atelier_gold'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#0d0d10', 'color' => '#f8f6f0'], ['padding' => TF::pad('16', '16', '60', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
