<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class CartLocationsTemplates
{
    public static function all(bool $isIt): array
    {
        $steps = [
            ['bg' => '#efece6', 'color' => '#18181b', 'label' => $isIt ? '1. Menu' : '1. Menu'],
            ['bg' => '#264234', 'color' => '#f4f2ec', 'label' => $isIt ? '2. Carrello & Orario' : '2. Bag & Time'],
            ['bg' => '#efece6', 'color' => '#18181b', 'label' => $isIt ? '3. Conferma' : '3. Checkout'],
        ];

        $zonePills = [
            ['icon' => '•', 'label' => $isIt ? 'Centro Storico' : 'Downtown', 'url' => '#locations-list'],
            ['icon' => '•', 'label' => $isIt ? 'Zona Stazione' : 'Central Station', 'url' => '#locations-list'],
            ['icon' => '•', 'label' => $isIt ? 'Area Nord / Park' : 'North District', 'url' => '#locations-list'],
            ['icon' => '•', 'label' => $isIt ? 'Solo Ritiro' : 'Express Pickup', 'url' => '#locations-list'],
        ];

        return [
            array_merge(TF::meta('cart_upsell', 'cart_locations', '#ea580c'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_cu_top', 'center-focus', [
                            TF::col('col_cu_l', 20, []),
                            TF::col('col_cu_c', 60, [
                                TF::widget('w_cu_lh', 'ti_local_header', []),
                                TF::widget('w_cu_cb', 'ti_cart_box', ['wrapper_title' => $isIt ? 'Il tuo Ordine' : 'Your Order']),
                            ]),
                            TF::col('col_cu_r', 20, []),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('32', '16', '32', '16')]),
                        TF::section('sec_cu_up', 'cols-2', [
                            TF::col('col_cu_u1', 50, [TF::widget('w_cu_d1', 'dish_card', ['badge' => $isIt ? 'Abbinamento' : 'Pairing', 'title' => $isIt ? 'Dolce Artigianale della Casa' : 'House Artisan Dessert', 'price' => $isIt ? '€ 6,50' : '$6.50', 'button_text' => $isIt ? 'Aggiungi dal Menu' : 'Add from Menu'])]),
                            TF::col('col_cu_u2', 50, [TF::widget('w_cu_d2', 'dish_card', ['badge' => 'Drink', 'title' => $isIt ? 'Bibita / Birra Artigianale' : 'Craft Soda / Beer', 'price' => $isIt ? '€ 5,00' : '$5.00', 'button_text' => $isIt ? 'Aggiungi dal Menu' : 'Add from Menu'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('32', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('locations_finder', 'cart_locations', '#264234'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_lf_top', 'cols-1', [
                            TF::col('col_lf_t', 100, [
                                TF::widget('w_lf_h', 'heading', ['kicker' => $isIt ? 'I Nostri Ristoranti' : 'Our Locations', 'text' => $isIt ? 'Trova il locale più vicino a te' : 'Find a restaurant near you', 'tag' => 'h1'], ['align' => 'center', 'color' => '#1b2b23', 'kicker_color' => '#264234', 'font_size' => '36', 'font_size_tablet' => '30', 'font_size_mobile' => '25']),
                                TF::widget('w_lf_srch', 'ti_local_search', [], ['theme_preset' => 'botanical_sage']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('36', '16', '32', '16')]),
                        TF::section('sec_lf_body', 'sidebar-right', [
                            TF::col('col_lf_list', 60, [TF::widget('w_lf_ll', 'ti_location_list', [], ['theme_preset' => 'botanical_sage'])]),
                            TF::col('col_lf_map', 40, [TF::widget('w_lf_m', 'map', [], ['height' => '420'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('32', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('cart_deliveroo_checkout_hub', 'cart_locations', '#264234'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_cd_prog', 'cols-1', [
                            TF::col('col_cd_p', 100, [
                                TF::widget('w_cd_st', 'html', ['html' => TF::progressStepsHtml($steps)]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('20', '16', '12', '16')]),
                        TF::section('sec_cd_main', 'sidebar-right', [
                            TF::col('col_cd_left', 62, [
                                TF::widget('w_cd_lh', 'ti_local_header', [], ['theme_preset' => 'botanical_sage']),
                                TF::widget('w_cd_ff', 'ti_fulfillment', ['wrapper_title' => $isIt ? 'Consegna o Ritiro' : 'Delivery or Pickup'], ['theme_preset' => 'botanical_sage']),
                            ]),
                            TF::col('col_cd_right', 38, [
                                TF::widget('w_cd_cb', 'ti_cart_box', ['wrapper_title' => $isIt ? 'Riepilogo Carrello' : 'Bag Summary'], ['theme_preset' => 'botanical_sage']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('24', '16', '28', '16')]),
                        TF::section('sec_cd_addons', 'cols-3', [
                            TF::col('col_cd_a1', 33.333, [TF::widget('w_cd_dc1', 'dish_card', ['badge' => 'Extra', 'title' => $isIt ? 'Patatine Tartufate' : 'Truffle Parm Fries', 'price' => $isIt ? '€ 5,90' : '$6.50'], ['badge_color' => '#264234', 'border_color' => '#dce2db'])]),
                            TF::col('col_cd_a2', 33.333, [TF::widget('w_cd_dc2', 'dish_card', ['badge' => 'Drink', 'title' => $isIt ? 'Limonata Artigianale Yuzu' : 'Craft Yuzu Lemonade', 'price' => $isIt ? '€ 4,50' : '$4.90'], ['badge_color' => '#264234', 'border_color' => '#dce2db'])]),
                            TF::col('col_cd_a3', 33.333, [TF::widget('w_cd_dc3', 'dish_card', ['badge' => 'Sweet', 'title' => $isIt ? 'Mochi Gelato 3pz' : 'Ice Cream Mochi Trio', 'price' => $isIt ? '€ 6,50' : '$6.90'], ['badge_color' => '#264234', 'border_color' => '#dce2db'])]),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('28', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('checkout_ubereats_focus', 'cart_locations', '#18181b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_cub_kpi', 'cols-1', [
                            TF::col('col_cub_k', 100, [
                                TF::widget('w_cub_stat', 'html', ['html' => TF::statStripHtml([
                                    ['val' => 'SSL', 'label' => $isIt ? 'Pagamento cifrato sicuro' : 'Encrypted checkout'],
                                    ['val' => '0%', 'label' => $isIt ? 'Zero sovrapprezzo app' : 'Zero hidden app fee'],
                                    ['val' => 'Live', 'label' => $isIt ? 'Invio diretto in cucina' : 'Instant kitchen link'],
                                    ['val' => 'Card', 'label' => $isIt ? 'Carta / Apple & GPay' : 'Card / Apple & GPay'],
                                ], '#111114', '#f4f4f5', '#f4f4f5', 'rgba(255,255,255,0.1)')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '14px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#f4f4f5'], ['padding' => TF::pad('24', '16', '16', '16')]),
                        TF::section('sec_cub_chk', 'center-focus', [
                            TF::col('col_cub_l', 15, []),
                            TF::col('col_cub_c', 70, [
                                TF::widget('w_cub_lh', 'ti_local_header', [], ['theme_preset' => 'noir']),
                                TF::widget('w_cub_co', 'ti_checkout', ['wrapper_title' => $isIt ? 'Completa il tuo Ordine' : 'Complete Your Order'], ['theme_preset' => 'noir']),
                            ]),
                            TF::col('col_cub_r', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#f4f4f5'], ['padding' => TF::pad('12', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('locations_wolt_multi_city', 'cart_locations', '#b4532a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_lwm_hero', 'cols-1', [
                            TF::col('col_lwm_h', 100, [
                                TF::widget('w_lwm_hd', 'heading', ['kicker' => $isIt ? 'Copertura Quartieri' : 'Neighborhood Delivery', 'text' => $isIt ? 'Trova la Cucina più vicina a te' : 'Find your closest kitchen hub', 'tag' => 'h1'], ['align' => 'center', 'color' => '#faf6f0', 'kicker_color' => '#c9a646', 'font_size' => '40', 'font_size_tablet' => '32', 'font_size_mobile' => '26']),
                                TF::widget('w_lwm_srch', 'ti_local_search', [], ['theme_preset' => 'terracotta']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#141417'], ['padding' => TF::pad('36', '16', '28', '16')]),
                        TF::section('sec_lwm_pills', 'cols-1', [
                            TF::col('col_lwm_p', 100, [
                                TF::widget('w_lwm_pl', 'html', ['html' => TF::cuisineStripHtml($zonePills, false, '#e8ddd2')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('16', '16', '12', '16')]),
                        TF::section('sec_lwm_list', 'sidebar-right', [
                            TF::col('col_lwm_l1', 58, [TF::widget('w_lwm_ll', 'ti_location_list', [], ['theme_preset' => 'terracotta'])]),
                            TF::col('col_lwm_l2', 42, [
                                TF::widget('w_lwm_map', 'map', [], ['height' => '340']),
                                TF::widget('w_lwm_inf', 'info_box', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('28', '16', '48', '16'), 'css_id' => 'locations-list']),
                    ],
                ],
            ]),

            array_merge(TF::meta('locations_dark_flagships', 'cart_locations', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ldf_mq', 'cols-1', [
                            TF::col('col_ldf_m', 100, [
                                TF::widget('w_ldf_mq', 'marquee_bar', [
                                    'items' => $isIt ? "Sale Private & Dehors\nAsporto Prioritario\nParcheggio Riservato\nPrenotazioni Online" : "Private Dining & Terrace\nExpress Curbside Pickup\nValet Access\nDirect Table Reservations",
                                    'separator' => '✦',
                                ], ['bg_color' => '#140d0a', 'text_color' => '#e6c387', 'border_color' => '#cfa96c58', 'speed' => '24', 'font_size' => '13']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], [], ['padding' => TF::pad('0', '0', '0', '0')]),
                        TF::section('sec_ldf_ps', 'cols-1', [
                            TF::col('col_ldf_p', 100, [
                                TF::widget('w_ldf_px', 'parallax_showcase', [
                                    'layout' => 'left',
                                    'kicker' => $isIt ? 'I Nostri Locali Flagship' : 'Our Flagship Venues',
                                    'title' => $isIt ? 'Atmosfera unica in *ogni quartiere*' : 'Signature ambiance *across town*',
                                    'description' => $isIt ? 'Ogni sede ha cucina espressa dedicata, menu stagionale completo e consegna prioritaria nella propria zona.' : 'Each location features a dedicated live kitchen, full seasonal menu, and priority local couriers.',
                                    'button_text' => $isIt ? 'Prenota Tavolo' : 'Book a Table',
                                    'button_url' => '/reservation',
                                ], ['bg_color' => '#180e0e', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'border_color' => '#cfa96c58', 'font_family' => 'Cormorant Garamond', 'parallax_strength' => '40']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_ldf_body', 'sidebar-right', [
                            TF::col('col_ldf_ll', 58, [TF::widget('w_ldf_ti', 'ti_location_list', [], ['theme_preset' => 'atelier_gold'])]),
                            TF::col('col_ldf_mp', 42, [TF::widget('w_ldf_map', 'map', [], ['height' => '400'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('12', '16', '52', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
