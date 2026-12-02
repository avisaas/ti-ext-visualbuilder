<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class MenuTemplates
{
    public static function all(bool $isIt): array
    {
        $quickPills = [
            ['icon' => '🔥', 'label' => $isIt ? 'Più Ordinati' : 'Popular', 'url' => '#menu-list'],
            ['icon' => '🍔', 'label' => 'Burger', 'url' => '#menu-list'],
            ['icon' => '🍕', 'label' => 'Pizza', 'url' => '#menu-list'],
            ['icon' => '🍣', 'label' => 'Sushi', 'url' => '#menu-list'],
            ['icon' => '🍰', 'label' => $isIt ? 'Dolci' : 'Desserts', 'url' => '#menu-list'],
        ];

        return [
            array_merge(TF::meta('menus_classic_2col', 'menu', '#0284c7'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mn_top', 'sidebar-right', [
                            TF::col('col_mn_tl', 66.667, [TF::widget('w_mn_lh', 'ti_local_header', [], ['theme_preset' => 'modern_light'])]),
                            TF::col('col_mn_tr', 33.333, [TF::widget('w_mn_ff', 'ti_fulfillment', [], ['theme_preset' => 'modern_light'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '20px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#ffffff', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => TF::pad('20', '16', '20', '16')]),
                        TF::section('sec_mn_cats', 'cols-1', [
                            TF::col('col_mn_c', 100, [TF::widget('w_mn_cat', 'ti_category_list', [], ['theme_preset' => 'modern_light', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => TF::pad('10', '16', '10', '16')]),
                        TF::section('sec_mn_body', 'narrow-right', [
                            TF::col('col_mn_items', 70, [TF::widget('w_mn_list', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => false], ['theme_preset' => 'modern_light', 'menu_columns' => '2'])]),
                            TF::col('col_mn_cart', 30, [TF::widget('w_mn_cart', 'ti_cart_box', [], ['theme_preset' => 'modern_light'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('28', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_promo_showcase', 'menu', '#7c3aed'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mp_ban', 'cols-1', [
                            TF::col('col_mp_b', 100, [
                                TF::widget('w_mp_ban', 'promo_banner', [
                                    'title' => $isIt ? 'Ordina dal nostro sito: Consegna Gratuita sopra i 30€!' : 'Order Direct: Free Delivery Over $30!',
                                    'subtitle' => $isIt ? 'Approfitta anche dello sconto immediato inserendo il codice nel carrello.' : 'Apply this coupon code directly at checkout.',
                                    'coupon_code' => 'MENUWEB',
                                    'button_text' => '',
                                ], ['bg_color' => '#4f46e5']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], [], ['padding' => TF::pad('20', '16', '12', '16')]),
                        TF::section('sec_mp_head', 'sidebar-right', [
                            TF::col('col_mp_hl', 66.667, [TF::widget('w_mp_lh', 'ti_local_header', [], ['theme_preset' => 'modern_light', 'accent_color' => '#4f46e5'])]),
                            TF::col('col_mp_hr', 33.333, [TF::widget('w_mp_ff', 'ti_fulfillment', [], ['theme_preset' => 'modern_light', 'accent_color' => '#4f46e5'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('12', '16', '16', '16')]),
                        TF::section('sec_mp_cats', 'cols-1', [
                            TF::col('col_mp_c', 100, [TF::widget('w_mp_cat', 'ti_category_list', [], ['theme_preset' => 'modern_light', 'accent_color' => '#4f46e5', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('10', '16', '10', '16')]),
                        TF::section('sec_mp_body', 'narrow-right', [
                            TF::col('col_mp_items', 70, [TF::widget('w_mp_list', 'ti_menu_items', ['showThumb' => true], ['theme_preset' => 'modern_light', 'accent_color' => '#4f46e5', 'menu_columns' => '2'])]),
                            TF::col('col_mp_cart', 30, [TF::widget('w_mp_cart', 'ti_cart_box', [], ['theme_preset' => 'modern_light', 'accent_color' => '#4f46e5'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('24', '16', '32', '16')]),
                        TF::section('sec_mp_faq', 'cols-1', [
                            TF::col('col_mp_fq', 100, [
                                TF::widget('w_mp_fqh', 'heading', ['text' => $isIt ? 'Informazioni su Allergeni & Consegne' : 'Allergens & Delivery Info', 'tag' => 'h4'], ['font_size' => '22']),
                                TF::widget('w_mp_acc', 'accordion', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('32', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_deliveroo_storefront', 'menu', '#00ccbc'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mdl_top', 'sidebar-right', [
                            TF::col('col_mdl_lh', 68, [TF::widget('w_mdl_lh', 'ti_local_header', [], ['theme_preset' => 'mint_fresh', 'bg_color' => '#ffffff'])]),
                            TF::col('col_mdl_ff', 32, [TF::widget('w_mdl_ff', 'ti_fulfillment', ['wrapper_title' => $isIt ? 'Modalità' : 'Fulfillment'], ['theme_preset' => 'mint_fresh', 'bg_color' => '#ffffff'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f4fbfa'], ['padding' => TF::pad('20', '16', '16', '16')]),
                        TF::section('sec_mdl_cat', 'cols-1', [
                            TF::col('col_mdl_c', 100, [TF::widget('w_mdl_cat', 'ti_category_list', [], ['theme_preset' => 'mint_fresh', 'bg_color' => '#ffffff', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#ffffff'], ['padding' => TF::pad('10', '16', '10', '16'), 'css_class' => 'vb-glass-nav']),
                        TF::section('sec_mdl_body', 'narrow-right', [
                            TF::col('col_mdl_items', 70, [TF::widget('w_mdl_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'mint_fresh', 'menu_columns' => '2'])]),
                            TF::col('col_mdl_cart', 30, [TF::widget('w_mdl_cart', 'ti_cart_box', ['wrapper_title' => $isIt ? 'Il tuo Ordine' : 'Your Basket'], ['theme_preset' => 'mint_fresh'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('24', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_ubereats_dark_menu', 'menu', '#06c167'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mub_top', 'sidebar-right', [
                            TF::col('col_mub_lh', 65, [TF::widget('w_mub_lh', 'ti_local_header', [], ['theme_preset' => 'noir'])]),
                            TF::col('col_mub_ff', 35, [TF::widget('w_mub_ff', 'ti_fulfillment', [], ['theme_preset' => 'noir'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#ffffff'], ['padding' => TF::pad('24', '16', '16', '16')]),
                        TF::section('sec_mub_picks', 'cols-2', [
                            TF::col('col_mub_p1', 50, [TF::widget('w_mub_d1', 'dish_card', ['badge' => '🔥 Top Duo', 'title' => $isIt ? 'Noir Burger + Fries + Drink' : 'Noir Burger Combo', 'price' => $isIt ? '€ 17,90' : '$18.50', 'button_text' => ''], ['bg_color' => '#141416', 'text_color' => '#ffffff', 'badge_color' => '#06c167', 'border_color' => '#27272a'])]),
                            TF::col('col_mub_p2', 50, [TF::widget('w_mub_d2', 'dish_card', ['badge' => 'Chef Choice', 'title' => $isIt ? 'Poke Salmone Crunchy' : 'Crispy Salmon Poke', 'price' => $isIt ? '€ 14,90' : '$15.50', 'button_text' => ''], ['bg_color' => '#141416', 'text_color' => '#ffffff', 'badge_color' => '#06c167', 'border_color' => '#27272a'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#09090b'], ['padding' => TF::pad('8', '16', '20', '16')]),
                        TF::section('sec_mub_cats', 'cols-1', [
                            TF::col('col_mub_c', 100, [TF::widget('w_mub_cat', 'ti_category_list', [], ['theme_preset' => 'noir', 'category_style' => 'chips'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#ffffff'], ['padding' => TF::pad('10', '16', '14', '16')]),
                        TF::section('sec_mub_body', 'narrow-right', [
                            TF::col('col_mub_items', 70, [TF::widget('w_mub_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'noir', 'menu_columns' => '2'])]),
                            TF::col('col_mub_cart', 30, [TF::widget('w_mub_cart', 'ti_cart_box', [], ['theme_preset' => 'noir', 'border_color' => '#06c167'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#ffffff'], ['padding' => TF::pad('16', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_wolt_grid_express', 'menu', '#009de0'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mwl_mq', 'cols-1', [
                            TF::col('col_mwl_m', 100, [
                                TF::widget('w_mwl_mq', 'marquee_bar', [
                                    'items' => $isIt ? "Consegna in 25 Min\nCaldo Garantito\nOrdina Direttamente Online\nZero Costi Extra" : "25-Min Delivery\nThermal Packaging\nOrder Official Direct\nZero Service Surcharge",
                                    'separator' => '•',
                                ], ['bg_color' => '#009de0', 'text_color' => '#ffffff', 'border_color' => '#0284c7', 'speed' => '26', 'font_size' => '12']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], [], ['padding' => TF::pad('0', '0', '0', '0')]),
                        TF::section('sec_mwl_top', 'sidebar-right', [
                            TF::col('col_mwl_lh', 68, [TF::widget('w_mwl_lh', 'ti_local_header', [], ['theme_preset' => 'nordic_cyan', 'bg_color' => '#ffffff'])]),
                            TF::col('col_mwl_ff', 32, [TF::widget('w_mwl_ff', 'ti_fulfillment', [], ['theme_preset' => 'nordic_cyan', 'bg_color' => '#ffffff'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f0f9ff'], ['padding' => TF::pad('20', '16', '16', '16')]),
                        TF::section('sec_mwl_cat', 'cols-1', [
                            TF::col('col_mwl_c', 100, [TF::widget('w_mwl_cat', 'ti_category_list', [], ['theme_preset' => 'nordic_cyan', 'bg_color' => '#ffffff', 'category_style' => 'chips'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#ffffff'], ['padding' => TF::pad('10', '16', '10', '16')]),
                        TF::section('sec_mwl_body', 'narrow-right', [
                            TF::col('col_mwl_items', 70, [TF::widget('w_mwl_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'nordic_cyan', 'menu_columns' => '3'])]),
                            TF::col('col_mwl_cart', 30, [TF::widget('w_mwl_cart', 'ti_cart_box', [], ['theme_preset' => 'nordic_cyan'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('20', '16', '32', '16')]),
                        TF::section('sec_mwl_faq', 'cols-1', [
                            TF::col('col_mwl_f', 100, [TF::widget('w_mwl_acc', 'accordion', [])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('24', '16', '40', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_foodpanda_deals_hub', 'menu', '#d70f64'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mfp_deals', 'cols-2', [
                            TF::col('col_mfp_d1', 50, [TF::widget('w_mfp_b1', 'promo_banner', ['title' => $isIt ? '-15% Ordine Web' : '15% Off Direct', 'subtitle' => $isIt ? 'Valido su tutto il menu' : 'Valid storewide tonight', 'coupon_code' => 'PAVO15', 'button_text' => ''], ['bg_color' => '#d70f64', 'border_radius' => '16'])]),
                            TF::col('col_mfp_d2', 50, [TF::widget('w_mfp_b2', 'promo_banner', ['title' => $isIt ? 'Consegna Gratis €25+' : 'Free Delivery $25+', 'subtitle' => $isIt ? 'Applicabile al checkout' : 'Apply right in your bag', 'coupon_code' => 'FREEDEL', 'button_text' => ''], ['bg_color' => '#9d174d', 'border_radius' => '16'])]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#fdf2f8'], ['padding' => TF::pad('20', '16', '14', '16')]),
                        TF::section('sec_mfp_top', 'sidebar-right', [
                            TF::col('col_mfp_lh', 66.667, [TF::widget('w_mfp_lh', 'ti_local_header', [], ['theme_preset' => 'crimson_deals', 'accent_color' => '#d70f64'])]),
                            TF::col('col_mfp_ff', 33.333, [TF::widget('w_mfp_ff', 'ti_fulfillment', [], ['theme_preset' => 'crimson_deals', 'accent_color' => '#d70f64'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('16', '16', '12', '16')]),
                        TF::section('sec_mfp_cat', 'cols-1', [
                            TF::col('col_mfp_c', 100, [TF::widget('w_mfp_cat', 'ti_category_list', [], ['theme_preset' => 'crimson_deals', 'accent_color' => '#d70f64', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#fdf2f8'], ['padding' => TF::pad('10', '16', '10', '16')]),
                        TF::section('sec_mfp_body', 'narrow-right', [
                            TF::col('col_mfp_items', 70, [TF::widget('w_mfp_items', 'ti_menu_items', ['showThumb' => true], ['theme_preset' => 'crimson_deals', 'accent_color' => '#d70f64'])]),
                            TF::col('col_mfp_cart', 30, [TF::widget('w_mfp_cart', 'ti_cart_box', [], ['theme_preset' => 'crimson_deals', 'accent_color' => '#d70f64'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('24', '16', '28', '16')]),
                        TF::section('sec_mfp_sweet', 'cols-2', [
                            TF::col('col_mfp_s1', 50, [TF::widget('w_mfp_dc1', 'dish_card', ['badge' => $isIt ? 'Dolce' : 'Dessert', 'title' => $isIt ? 'Tiramisù della Casa' : 'Classic Tiramisu', 'price' => $isIt ? '€ 6,50' : '$6.90'], ['badge_color' => '#d70f64'])]),
                            TF::col('col_mfp_s2', 50, [TF::widget('w_mfp_dc2', 'dish_card', ['badge' => 'Snack', 'title' => $isIt ? 'Patatine Crispy + 2 Salse' : 'Loaded Fries + 2 Dips', 'price' => $isIt ? '€ 5,50' : '$5.90'], ['badge_color' => '#be185d'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#fdf2f8'], ['padding' => TF::pad('24', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_glovo_playful_grid', 'menu', '#ffc244'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mgl_top', 'sidebar-right', [
                            TF::col('col_mgl_lh', 66.667, [TF::widget('w_mgl_lh', 'ti_local_header', [], ['theme_preset' => 'sunshine_pop', 'bg_color' => '#ffffff'])]),
                            TF::col('col_mgl_ff', 33.333, [TF::widget('w_mgl_ff', 'ti_fulfillment', [], ['theme_preset' => 'sunshine_pop', 'bg_color' => '#ffffff'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#ffc244'], ['padding' => TF::pad('20', '16', '16', '16')]),
                        TF::section('sec_mgl_pills', 'cols-1', [
                            TF::col('col_mgl_p', 100, [
                                TF::widget('w_mgl_pills', 'html', ['html' => TF::cuisineStripHtml($quickPills, false, '#fcd34d')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#fff9eb'], ['padding' => TF::pad('14', '16', '10', '16')]),
                        TF::section('sec_mgl_cat', 'cols-1', [
                            TF::col('col_mgl_c', 100, [TF::widget('w_mgl_cat', 'ti_category_list', [], ['theme_preset' => 'sunshine_pop', 'category_style' => 'pills'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#fff9eb'], ['padding' => TF::pad('6', '16', '10', '16')]),
                        TF::section('sec_mgl_body', 'narrow-right', [
                            TF::col('col_mgl_items', 70, [TF::widget('w_mgl_items', 'ti_menu_items', ['showThumb' => true], ['theme_preset' => 'sunshine_pop', 'menu_columns' => '2'])]),
                            TF::col('col_mgl_cart', 30, [TF::widget('w_mgl_cart', 'ti_cart_box', [], ['theme_preset' => 'sunshine_pop'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('24', '16', '48', '16'), 'css_id' => 'menu-list']),
                    ],
                ],
            ]),

            array_merge(TF::meta('menus_atelier_omakase', 'menu', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_mat_ban', 'cols-1', [
                            TF::col('col_mat_h', 100, [
                                TF::widget('w_mat_head', 'heading', ['kicker' => $isIt ? 'Carta Stagionale • Atelier' : 'Seasonal Menu • Atelier', 'text' => $isIt ? 'Selezioni dello Chef & Degustazioni' : 'Chef Selections & Seasonal Cuts', 'tag' => 'h1'], ['align' => 'center', 'color' => '#fcf2e4', 'kicker_color' => '#e6c387', 'font_family' => 'Cormorant Garamond', 'font_size' => '48', 'font_size_tablet' => '38', 'font_size_mobile' => '30']),
                                TF::widget('w_mat_ff', 'ti_fulfillment', [], ['theme_preset' => 'atelier_gold']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '14px'], ['background_type' => 'color', 'background_color' => '#100b09', 'color' => '#fcf2e4'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_mat_cat', 'cols-1', [
                            TF::col('col_mat_c', 100, [TF::widget('w_mat_cat', 'ti_category_list', [], ['theme_preset' => 'atelier_gold', 'category_style' => 'underline'])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('8', '16', '12', '16')]),
                        TF::section('sec_mat_body', 'narrow-right', [
                            TF::col('col_mat_items', 70, [TF::widget('w_mat_items', 'ti_menu_items', ['isGrouped' => true, 'showThumb' => true], ['theme_preset' => 'atelier_gold', 'menu_columns' => '1'])]),
                            TF::col('col_mat_cart', 30, [TF::widget('w_mat_cart', 'ti_cart_box', [], ['theme_preset' => 'atelier_gold'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('20', '16', '52', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
