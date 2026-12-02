<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class HomeTemplates
{
    public static function all(bool $isIt): array
    {
        $cuisines = [
            ['icon' => '🍔', 'label' => $isIt ? 'Burger & Smash' : 'Burgers', 'url' => '/local/menus'],
            ['icon' => '🍕', 'label' => 'Pizza', 'url' => '/local/menus'],
            ['icon' => '🍣', 'label' => 'Sushi & Poke', 'url' => '/local/menus'],
            ['icon' => '🥗', 'label' => $isIt ? 'Insalate & Bowl' : 'Healthy Bowls', 'url' => '/local/menus'],
            ['icon' => '🍝', 'label' => $isIt ? 'Cucina Italiana' : 'Italian', 'url' => '/local/menus'],
            ['icon' => '🍰', 'label' => $isIt ? 'Dolci' : 'Desserts', 'url' => '/local/menus'],
            ['icon' => '🥤', 'label' => 'Drinks', 'url' => '/local/menus'],
        ];

        return [
            array_merge(TF::meta('home_modern_bistro', 'home', '#142923'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hm_hero', 'cols-1', [
                            TF::col('col_hm_hero', 100, [
                                TF::widget('w_hm_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Consegna Rapida • Cucina Espressa' : 'Fast Delivery • Freshly Prepared',
                                    'title' => $isIt ? 'Il gusto autentico del nostro ristorante a casa tua' : 'Authentic restaurant flavors delivered straight to your door',
                                    'subtitle' => $isIt ? 'Ordina online in pochi secondi per consegna a domicilio o ritiro in sede.' : 'Order online in seconds for quick delivery or effortless pickup.',
                                    'primary_text' => $isIt ? 'Ordina dal Menu' : 'Order from Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Tavolo' : 'Book a Table',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#142923', 'text_color' => '#fff9e9', 'accent_color' => '#efd18f', 'border_radius' => '20', 'min_height' => '400']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_hm_search', 'center-focus', [
                            TF::col('col_hm_sl', 20, []),
                            TF::col('col_hm_sc', 60, [
                                TF::widget('w_hm_search', 'ti_local_search', ['wrapper_title' => $isIt ? 'Verifica la consegna nella tua zona' : 'Check delivery availability in your area']),
                            ]),
                            TF::col('col_hm_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('36', '16', '36', '16')]),
                        TF::section('sec_hm_feat3', 'cols-3', [
                            TF::col('col_hm_f1', 33.333, [TF::widget('w_hm_ib1', 'icon_box', ['icon' => 'fa fa-leaf', 'title' => $isIt ? 'Ingredienti Freschi' : 'Fresh Ingredients', 'description' => $isIt ? 'Materie prime selezionate ogni mattina dai migliori fornitori locali.' : 'Handpicked seasonal produce sourced fresh every single morning.'])]),
                            TF::col('col_hm_f2', 33.333, [TF::widget('w_hm_ib2', 'icon_box', ['icon' => 'fa fa-motorcycle', 'title' => $isIt ? 'Consegna in 30 Min' : '30-Min Delivery', 'description' => $isIt ? 'Rider dedicati e packaging termico per piatti sempre caldi.' : 'Dedicated couriers and insulated packaging for hot, crisp dishes.'])]),
                            TF::col('col_hm_f3', 33.333, [TF::widget('w_hm_ib3', 'icon_box', ['icon' => 'fa fa-award', 'title' => $isIt ? 'Ordine Diretto' : 'Direct Ordering', 'description' => $isIt ? 'Prezzi trasparenti e vantaggi esclusivi ordinando dal sito ufficiale.' : 'Transparent prices and exclusive perks when you order direct.'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('40', '16', '24', '16')]),
                        TF::section('sec_hm_tifeat', 'cols-1', [
                            TF::col('col_hm_tf', 100, [
                                TF::widget('w_hm_tf', 'ti_featured_items', ['wrapper_title' => $isIt ? 'I Piatti più Richiesti' : 'Customer Favorites']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('24', '16', '36', '16')]),
                        TF::section('sec_hm_rev', 'cols-2', [
                            TF::col('col_hm_r1', 50, [TF::widget('w_hm_rv1', 'testimonial', ['quote' => $isIt ? 'Piatti curatissimi e consegna puntualissima, esperienza top!' : 'Outstanding dishes and super punctual delivery, truly top-notch!', 'author' => 'Sarah L.', 'role' => 'Google Review'])]),
                            TF::col('col_hm_r2', 50, [TF::widget('w_hm_rv2', 'testimonial', ['quote' => $isIt ? 'Ordinare online è semplicissimo e il menu è sempre aggiornato.' : 'Ordering online is effortless and the menu is always fresh and accurate.', 'author' => 'David P.', 'role' => $isIt ? 'Cliente abituale' : 'Regular Guest'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('36', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('home_atelier_webgl', 'home', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_at_hero', 'cols-1', [
                            TF::col('col_at_hero', 100, [
                                TF::widget('w_at_three', 'three_hero', [
                                    'preset' => 'gold_embers',
                                    'badge' => $isIt ? 'Cucina Contemporanea • Esperienza WebGL' : 'Contemporary Dining • WebGL Experience',
                                    'title' => $isIt ? 'L\'arte della cucina *Atelier*' : 'The art of *Atelier* cuisine',
                                    'subtitle' => $isIt ? 'Atmosfera interattiva Three.js, percorsi degustazione stagionali e prenotazione tavolo o ordine online.' : 'Interactive Three.js atmosphere, seasonal tasting experiences, and effortless reservations or direct ordering.',
                                    'primary_text' => $isIt ? 'Esplora il Menu' : 'Browse Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Tavolo' : 'Reserve Table',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#100b09', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'glow_color' => '#e6c387', 'font_family' => 'Cormorant Garamond', 'min_height' => '580', 'border_radius' => '20']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '0px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('20', '16', '20', '16')]),
                        TF::section('sec_at_mq', 'cols-1', [
                            TF::col('col_at_mq', 100, [
                                TF::widget('w_at_mq', 'marquee_bar', [], ['bg_color' => '#140d0a', 'text_color' => '#e6c387', 'border_color' => '#cfa96c58', 'speed' => '24', 'font_size' => '13']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], ['background_type' => 'color', 'background_color' => '#140d0a'], ['padding' => TF::pad('0', '0', '0', '0')]),
                        TF::section('sec_at_ps', 'cols-1', [
                            TF::col('col_at_ps', 100, [
                                TF::widget('w_at_ps', 'parallax_showcase', [
                                    'layout' => 'left',
                                    'kicker' => $isIt ? 'Maestria • Atmosfera Serale' : 'Philosophy • Evening Craft',
                                    'title' => $isIt ? 'Vieni a *trovarci*' : 'Come discover our *table*',
                                    'description' => $isIt ? 'Ingredienti selezionati ogni giorno, tagli espressi al momento e un ambiente intimo illuminato da luci calde.' : 'Hand-selected seasonal ingredients, crisp precision cuts, and an intimate dining room bathed in warm candlelight.',
                                    'button_text' => $isIt ? 'Prenota un Tavolo' : 'Book Your Table',
                                    'button_url' => '/reservation',
                                ], ['bg_color' => '#190d0e', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'border_color' => '#cfa96c58', 'font_family' => 'Cormorant Garamond', 'parallax_strength' => '45', 'tilt_hover' => true, 'reveal_scroll' => true]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('40', '16', '40', '16')]),
                        TF::section('sec_at_feat', 'cols-1', [
                            TF::col('col_at_ft', 100, [
                                TF::widget('w_at_ti', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Selezione Signature' : 'Signature Selection'], ['theme_preset' => 'atelier_gold']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#100b09', 'color' => '#fcf2e4'], ['padding' => TF::pad('16', '16', '56', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('home_neon_cyber_bistro', 'home', '#818cf8'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_kn_hero', 'cols-1', [
                            TF::col('col_kn_hero', 100, [
                                TF::widget('w_kn_three', 'three_hero', [
                                    'preset' => 'silk_waves',
                                    'badge' => $isIt ? 'Ordina in 3 Click • Esperienza 3D' : 'Order in Seconds • 3D Motion',
                                    'title' => $isIt ? 'Sapori moderni in *movimento*' : 'Modern flavors in *motion*',
                                    'subtitle' => $isIt ? 'Sfondo interattivo Three.js, ricerca consegna istantanea e piatti sempre freschi a casa tua.' : 'Interactive Three.js waves, instant delivery lookup, and chef-crafted dishes delivered hot.',
                                    'primary_text' => $isIt ? 'Ordina Ora' : 'Order Now',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Tavolo' : 'Reserve Table',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#0b1120', 'text_color' => '#f8fafc', 'accent_color' => '#818cf8', 'glow_color' => '#38bdf8', 'font_family' => 'Space Grotesk', 'min_height' => '520', 'border_radius' => '22']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0f172a'], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_kn_srch', 'center-focus', [
                            TF::col('col_kn_sl', 20, []),
                            TF::col('col_kn_sc', 60, [
                                TF::widget('w_kn_ls', 'ti_local_search', ['wrapper_title' => $isIt ? 'Inserisci il tuo CAP o indirizzo' : 'Check instant delivery coverage'], ['theme_preset' => 'noir', 'accent_color' => '#818cf8', 'button_text_color' => '#ffffff', 'bg_color' => 'rgba(30,41,59,0.72)', 'card_bg' => '#1e293b', 'border_color' => 'rgba(129,140,248,0.35)']),
                            ]),
                            TF::col('col_kn_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#f8fafc'], ['padding' => TF::pad('12', '16', '32', '16'), 'css_class' => 'vb-glass-card vb-tilt-card']),
                        TF::section('sec_kn_cards', 'cols-3', [
                            TF::col('col_kn_c1', 33.333, [TF::widget('w_kn_ic1', 'icon_box', ['icon' => 'fa fa-bolt', 'title' => $isIt ? 'Consegna Lampo' : 'Express Dispatch', 'description' => $isIt ? 'Monitoraggio ordini in tempo reale dalla cucina a casa.' : 'Real-time order prep and thermal packaging to your door.'], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'title_color' => '#ffffff', 'icon_color' => '#818cf8', 'icon_bg' => 'rgba(129,140,248,0.16)', 'border_color' => '#334155'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            TF::col('col_kn_c2', 33.333, [TF::widget('w_kn_ic2', 'icon_box', ['icon' => 'fa fa-gem', 'title' => $isIt ? 'Qualità Signature' : 'Curated Quality', 'description' => $isIt ? 'Ricette contemporanee e ingredienti tracciati ogni giorno.' : 'Contemporary pairings and traceable daily ingredients.'], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'title_color' => '#ffffff', 'icon_color' => '#38bdf8', 'icon_bg' => 'rgba(56,189,248,0.16)', 'border_color' => '#334155'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            TF::col('col_kn_c3', 33.333, [TF::widget('w_kn_ic3', 'icon_box', ['icon' => 'fa fa-calendar-check', 'title' => $isIt ? 'Tavoli in 1 Click' : 'Instant Tables', 'description' => $isIt ? 'Scegli data, orario e sala direttamente dal tuo smartphone.' : 'Pick date, time, and dining preferences in seconds.'], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'title_color' => '#ffffff', 'icon_color' => '#a78bfa', 'icon_bg' => 'rgba(167,139,250,0.16)', 'border_color' => '#334155'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#0f172a'], ['padding' => TF::pad('12', '16', '36', '16')]),
                        TF::section('sec_kn_feat', 'cols-1', [
                            TF::col('col_kn_ft', 100, [
                                TF::widget('w_kn_ti', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Piatti più Scelti' : 'Trending Menu Picks'], ['theme_preset' => 'noir', 'accent_color' => '#818cf8', 'button_text_color' => '#ffffff', 'bg_color' => '#1e293b', 'border_color' => '#334155']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#f8fafc'], ['padding' => TF::pad('12', '16', '52', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('home_dark_luxury', 'home', '#0f172a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hdl_hero', 'cols-1', [
                            TF::col('col_hdl_h', 100, [
                                TF::widget('w_hdl_hero', 'hero', [
                                    'layout' => 'centered',
                                    'badge' => $isIt ? 'Cucina Contemporanea • Esperienza Unica' : 'Contemporary Dining • Signature Craft',
                                    'title' => $isIt ? 'L\'arte del gusto in ogni singolo dettaglio' : 'The art of flavor in every single detail',
                                    'subtitle' => $isIt ? 'Scopri i percorsi degustazione dello chef o prenota il tuo tavolo per questa sera.' : 'Discover our chef tasting menus or reserve your table for tonight.',
                                    'primary_text' => $isIt ? 'Esplora il Menu' : 'Explore Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Ora' : 'Reserve Now',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#0b1120', 'text_color' => '#f8fafc', 'accent_color' => '#eab308', 'border_radius' => '20', 'min_height' => '440']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#0f172a'], ['padding' => TF::pad('36', '16', '36', '16')]),
                        TF::section('sec_hdl_cards', 'cols-2', [
                            TF::col('col_hdl_c1', 50, [
                                TF::widget('w_hdl_dc1', 'dish_card', ['badge' => 'Chef Signature', 'title' => $isIt ? 'Menu Degustazione Oro' : 'Gold Tasting Menu', 'price' => $isIt ? '€ 48,00' : '$48.00', 'description' => $isIt ? 'Un percorso completo tra antipasti, portate principali e dessert artigianale.' : 'A curated journey across starters, signature mains, and artisan dessert.'], ['bg_color' => '#1e293b', 'text_color' => '#f8fafc', 'badge_color' => '#ca8a04', 'border_color' => '#334155']),
                            ]),
                            TF::col('col_hdl_c2', 50, [
                                TF::widget('w_hdl_dc2', 'dish_card', ['badge' => $isIt ? 'Per 2 Persone' : 'For Two', 'title' => $isIt ? 'Luxury Box Serata' : 'Evening Sharing Box', 'price' => $isIt ? '€ 56,00' : '$56.00', 'description' => $isIt ? 'Perfetto da condividere a casa con una selezione esclusiva dello chef.' : 'Crafted for sharing at home with an exclusive chef selection.'], ['bg_color' => '#1e293b', 'text_color' => '#f8fafc', 'badge_color' => '#ca8a04', 'border_color' => '#334155']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#f8fafc'], ['padding' => TF::pad('16', '16', '48', '16')]),
                        TF::section('sec_hdl_feat', 'cols-1', [
                            TF::col('col_hdl_f', 100, [
                                TF::widget('w_hdl_ti', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Selezione del Giorno' : 'Today\'s Selection']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('40', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('home_fast_delivery', 'home', '#ff4900'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_hfd_ban', 'cols-1', [
                            TF::col('col_hfd_b', 100, [
                                TF::widget('w_hfd_ban', 'promo_banner', [
                                    'title' => $isIt ? 'Ordina Online: -10% sul Primo Ordine!' : 'Order Online: 10% Off Your First Order!',
                                    'subtitle' => $isIt ? 'Valido su consegna a domicilio e ritiro in sede senza minimo d\'ordine.' : 'Valid on delivery and pickup orders with no minimum spend.',
                                    'coupon_code' => 'FIRST10',
                                    'button_text' => $isIt ? 'Vai al Menu' : 'Go to Menu',
                                    'button_url' => '/local/menus',
                                ]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('24', '16', '16', '16')]),
                        TF::section('sec_hfd_srch', 'cols-2', [
                            TF::col('col_hfd_s1', 50, [
                                TF::widget('w_hfd_h', 'heading', ['kicker' => $isIt ? 'Consegna Espressa' : 'Express Delivery', 'text' => $isIt ? 'Inserisci il tuo indirizzo e scopri cosa arriva in 30 minuti' : 'Enter your address and see what arrives in 30 minutes', 'tag' => 'h1'], ['font_size' => '38', 'font_size_tablet' => '32', 'font_size_mobile' => '26']),
                                TF::widget('w_hfd_ls', 'ti_local_search', []),
                            ], ['vertical_align' => 'center']),
                            TF::col('col_hfd_s2', 50, [
                                TF::widget('w_hfd_dc', 'dish_card', ['badge' => $isIt ? 'Offerta Flash' : 'Flash Deal', 'title' => $isIt ? 'Combo Famiglia' : 'Family Feast Combo', 'price' => $isIt ? '€ 29,90' : '$29.90']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#fff7ed'], ['padding' => TF::pad('36', '16', '36', '16')]),
                        TF::section('sec_hfd_faq', 'cols-1', [
                            TF::col('col_hfd_fq', 100, [
                                TF::widget('w_hfd_fqh', 'heading', ['text' => $isIt ? 'Domande Frequenti su Ordini e Consegne' : 'Ordering & Delivery FAQ', 'tag' => 'h3'], ['align' => 'center', 'font_size' => '28']),
                                TF::widget('w_hfd_acc', 'accordion', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('40', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 6. BOTANICAL LIMESTONE EDITORIAL (Vega)
            array_merge(TF::meta('home_deliveroo_mint', 'home', '#264234'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_dlv_hero', 'cols-1', [
                            TF::col('col_dlv_h', 100, [
                                TF::widget('w_dlv_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Consegna in 20–30 min • Prezzi Diretti' : '20–30 Min Delivery • Direct Kitchen Prices',
                                    'title' => $isIt ? 'I tuoi piatti preferiti, consegnati in pochi minuti.' : 'Restaurant dishes you love, delivered in minutes.',
                                    'subtitle' => $isIt ? 'Ordina direttamente dalla nostra cucina con tracciamento live e zero sovrapprezzi delle app terze.' : 'Order direct from our kitchen with live status updates and zero third-party markups.',
                                    'primary_text' => $isIt ? 'Sfoglia il Menu' : 'Order Now',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Ritiro in Sede' : 'Pickup Order',
                                    'secondary_url' => '/local/menus',
                                ], ['bg_color' => '#264234', 'text_color' => '#f4f2ec', 'accent_color' => '#dce2db', 'border_radius' => '20', 'min_height' => '410']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_dlv_srch', 'center-focus', [
                            TF::col('col_dlv_sl', 20, []),
                            TF::col('col_dlv_sc', 60, [
                                TF::widget('w_dlv_search', 'ti_local_search', ['wrapper_title' => $isIt ? 'Inserisci il tuo indirizzo per iniziare' : 'Enter your postcode to start ordering'], ['theme_preset' => 'botanical_sage', 'bg_color' => '#ffffff']),
                            ]),
                            TF::col('col_dlv_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('12', '16', '28', '16')]),
                        TF::section('sec_dlv_pills', 'cols-1', [
                            TF::col('col_dlv_p', 100, [
                                TF::widget('w_dlv_pills', 'html', ['html' => TF::cuisineStripHtml($cuisines, false, '#dce2db')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], [], ['padding' => TF::pad('18', '16', '14', '16')]),
                        TF::section('sec_dlv_dishes', 'cols-3', [
                            TF::col('col_dlv_d1', 33.333, [TF::widget('w_dlv_dc1', 'dish_card', ['badge' => $isIt ? 'Top Scelta' : 'Most Ordered', 'title' => $isIt ? 'Crispy Truffle Burger' : 'Crispy Truffle Smash', 'price' => $isIt ? '€ 14,50' : '$15.90', 'description' => $isIt ? 'Doppio smash patty, cheddar fuso, crema tartufata e brioche tostata.' : 'Double seared patty, aged cheddar, truffle glaze on toasted brioche.'], ['badge_color' => '#264234', 'border_color' => '#dce2db', 'border_radius' => '18'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            TF::col('col_dlv_d2', 33.333, [TF::widget('w_dlv_dc2', 'dish_card', ['badge' => '-20% Box', 'title' => $isIt ? 'Sushi Omakase 24pz' : 'Chef Sushi Box 24pc', 'price' => $isIt ? '€ 26,00' : '$27.90', 'description' => $isIt ? 'Selezione mista nigiri, uramaki salmone flambé e hosomaki freschi.' : 'Assorted salmon sashimi, seared spicy rolls, and crunchy maki.'], ['badge_color' => '#18181b', 'border_color' => '#dce2db', 'border_radius' => '18'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            TF::col('col_dlv_d3', 33.333, [TF::widget('w_dlv_dc3', 'dish_card', ['badge' => $isIt ? 'Espresso' : 'Hot Fresh', 'title' => $isIt ? 'Bowl Salmone & Avocado' : 'Salmon Teriyaki Bowl', 'price' => $isIt ? '€ 13,90' : '$14.50', 'description' => $isIt ? 'Riso basmati tiepido, avocado, edamame, sesamo tostato e salsa yuzu.' : 'Warm sushi rice, glazed salmon, fresh avocado, edamame, and yuzu drizzle.'], ['badge_color' => '#3d5a47', 'border_color' => '#dce2db', 'border_radius' => '18'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('16', '16', '28', '16')]),
                        TF::section('sec_dlv_app', 'cols-1', [
                            TF::col('col_dlv_ap', 100, [
                                TF::widget('w_dlv_app', 'html', ['html' => TF::appBannerHtml(
                                    $isIt ? 'Ordina ancora più veloce da smartphone' : 'Track every order straight to your door',
                                    $isIt ? 'Riordini in 1 tap, sconti dedicati e consegna tracciata minuto per minuto.' : '1-tap reordering, member-only drops, and direct live status tracking.',
                                    '#1b2b23',
                                    '#f4f2ec',
                                    '#dce2db',
                                    '#1b2b23'
                                )]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('16', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 7. SMOKED ESPRESSO & COPPER EDITORIAL (Helios)
            array_merge(TF::meta('home_glovo_sunshine', 'home', '#d19a66'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_glv_mq', 'cols-1', [
                            TF::col('col_glv_mq', 100, [
                                TF::widget('w_glv_mq', 'marquee_bar', [
                                    'items' => $isIt
                                        ? "Consegna Express in 25 Min\nZero Commissioni Nascoste\nCucina Espresso & Cantina\nCodice Ospiti: HELIOS15 -15%"
                                        : "25-Min Express Dispatch\nZero Hidden App Fees\nChef's Kitchen & Cellar\nGuest Code: HELIOS15 15% Off",
                                    'separator' => '•',
                                ], ['bg_color' => '#1c1714', 'text_color' => '#d19a66', 'border_color' => '#2e251e', 'speed' => '24', 'font_size' => '12']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], [], ['padding' => TF::pad('0', '0', '0', '0')]),
                        TF::section('sec_glv_hero', 'cols-1', [
                            TF::col('col_glv_h', 100, [
                                TF::widget('w_glv_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Casa Espresso • Consegna Diretta' : 'Espresso House • Direct Dispatch',
                                    'title' => $isIt ? 'Piatti caldi, degustazioni e dolci in meno di mezz\'ora.' : 'Warm plates, tasting boxes & patisserie in under 30 mins.',
                                    'subtitle' => $isIt ? 'Scegli consegna a domicilio oppure salta l\'attesa con il ritiro prioritario al banco.' : 'Pick doorstep courier delivery or glide past the queue with timed priority pickup.',
                                    'primary_text' => $isIt ? 'Ordina Subito' : 'Start Order',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Vedi Menu' : 'Browse Menu',
                                    'secondary_url' => '/local/menus',
                                ], ['bg_color' => '#14110f', 'text_color' => '#f5efe6', 'accent_color' => '#d19a66', 'border_radius' => '20', 'min_height' => '410']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#f7f3ec'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_glv_pills', 'cols-1', [
                            TF::col('col_glv_pl', 100, [
                                TF::widget('w_glv_pills', 'html', ['html' => TF::cuisineStripHtml($cuisines, false, '#e5dccf')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f7f3ec'], ['padding' => TF::pad('8', '16', '28', '16')]),
                        TF::section('sec_glv_stats', 'cols-1', [
                            TF::col('col_glv_st', 100, [
                                TF::widget('w_glv_stat', 'html', ['html' => TF::statStripHtml([
                                    ['val' => '24 min', 'label' => $isIt ? 'Tempo medio di consegna' : 'Average courier arrival'],
                                    ['val' => '4.9 ★', 'label' => $isIt ? 'Media recensioni verificate' : 'Verified guest rating'],
                                    ['val' => '0 €', 'label' => $isIt ? 'Costi extra di servizio' : 'Extra marketplace fees'],
                                    ['val' => '100%', 'label' => $isIt ? 'Preparato al momento' : 'Freshly made to order'],
                                ], '#ffffff', '#14110f', '#b47b44', '#e5dccf')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f7f3ec'], ['padding' => TF::pad('12', '16', '28', '16')]),
                        TF::section('sec_glv_ti', 'cols-1', [
                            TF::col('col_glv_tf', 100, [
                                TF::widget('w_glv_tf', 'ti_featured_items', ['wrapper_title' => $isIt ? 'I Preferiti di Oggi' : 'Today\'s Top Selections'], ['theme_preset' => 'espresso']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#14110f', 'color' => '#f5efe6'], ['padding' => TF::pad('36', '16', '52', '16')]),
                    ],
                ],
            ]),

            // 8. WARM STONE & TERRACOTTA UTILITY (Aldebaran)
            array_merge(TF::meta('home_justeat_orange', 'home', '#b4532a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_je_hero', 'cols-1', [
                            TF::col('col_je_h', 100, [
                                TF::widget('w_je_hero', 'hero', [
                                    'layout' => 'centered',
                                    'badge' => $isIt ? 'Ordine Ufficiale Diretto' : 'Official Direct Kitchen Order',
                                    'title' => $isIt ? 'È ora di ordinare qualcosa di autentico' : 'Seasonal kitchen plates, delivered warm.',
                                    'subtitle' => $isIt ? 'Inserisci il tuo CAP o indirizzo qui sotto per verificare la copertura e i tempi stimati.' : 'Pop your postcode in below to see live delivery times and tonight\'s kitchen specials.',
                                    'primary_text' => $isIt ? 'Vai al Menu Completo' : 'Browse Full Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Tavolo' : 'Book a Table',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#b4532a', 'text_color' => '#ffffff', 'accent_color' => '#18181b', 'border_radius' => '18', 'min_height' => '380']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '16', '16')]),
                        TF::section('sec_je_srch', 'center-focus', [
                            TF::col('col_je_sl', 20, []),
                            TF::col('col_je_sc', 60, [
                                TF::widget('w_je_search', 'ti_local_search', ['wrapper_title' => $isIt ? 'Trova la tua zona di consegna' : 'Find delivery to your street'], ['theme_preset' => 'terracotta', 'bg_color' => '#ffffff']),
                            ]),
                            TF::col('col_je_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('8', '16', '32', '16')]),
                        TF::section('sec_je_steps', 'cols-3', [
                            TF::col('col_je_st1', 33.333, [TF::widget('w_je_s1', 'html', ['html' => TF::stepCardHtml('01', $isIt ? 'Scegli zona & modalità' : 'Set address & mode', $isIt ? 'Indica consegna a domicilio o ritiro in sede all\'orario che preferisci.' : 'Pick fast doorstep delivery or effortless timed pickup.', '#ffffff', '#18181b', '#f3ebe2', '#b4532a')])]),
                            TF::col('col_je_st2', 33.333, [TF::widget('w_je_s2', 'html', ['html' => TF::stepCardHtml('02', $isIt ? 'Componi il tuo ordine' : 'Customize your meal', $isIt ? 'Aggiungi i tuoi piatti, salse e note per la cucina con prezzi diretti.' : 'Add mains, sides, sauces, and kitchen notes at menu prices.', '#ffffff', '#18181b', '#f3ebe2', '#b4532a')])]),
                            TF::col('col_je_st3', 33.333, [TF::widget('w_je_s3', 'html', ['html' => TF::stepCardHtml('03', $isIt ? 'Paga e gusta caldo' : 'Pay & enjoy piping hot', $isIt ? 'Carta, Apple/Google Pay o contanti alla consegna in massima sicurezza.' : 'Checkout securely with card, Apple Pay, Google Pay, or cash.', '#ffffff', '#18181b', '#f3ebe2', '#b4532a')])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('36', '16', '24', '16')]),
                        TF::section('sec_je_revs', 'cols-2', [
                            TF::col('col_je_r1', 50, [TF::widget('w_je_rv1', 'testimonial', ['quote' => $isIt ? 'Arrivato in 22 minuti ancora fumante! Sito super veloce anche da telefono.' : 'Arrived piping hot in 22 minutes! Ordering on mobile took 30 seconds.', 'author' => 'Giulia R.', 'role' => $isIt ? 'Ordine verificato' : 'Verified Order'])]),
                            TF::col('col_je_r2', 50, [TF::widget('w_je_rv2', 'testimonial', ['quote' => $isIt ? 'Prezzi più convenienti rispetto alle app di delivery e qualità sempre costante.' : 'Lower prices than marketplace apps and consistently fresh kitchen quality.', 'author' => 'Thomas K.', 'role' => $isIt ? 'Cliente abituale' : 'Repeat Diner'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 9. MIDNIGHT ONYX ARCHITECTURAL SPEED (Rigel)
            array_merge(TF::meta('home_ubereats_noir', 'home', '#18181b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ub_hero', 'cols-2', [
                            TF::col('col_ub_l', 55, [
                                TF::widget('w_ub_h', 'heading', ['kicker' => 'DIRECT DELIVERY • EXPRESS', 'text' => $isIt ? 'Ordina subito.\nZero attese.\nGusto puro.' : 'Crave it now.\nSkip the line.\nDelivered fast.', 'tag' => 'h1'], ['color' => '#ffffff', 'kicker_color' => '#a1a1aa', 'font_family' => 'Plus Jakarta Sans', 'font_size' => '50', 'font_size_tablet' => '38', 'font_size_mobile' => '32', 'font_weight' => '800', 'line_height' => '1.08']),
                                TF::widget('w_ub_t', 'text', ['html' => '<p>'.e($isIt ? 'Inserisci il tuo indirizzo per consegna prioritaria dalla nostra cucina direttamente a te.' : 'Enter your street address for priority dispatch straight from kitchen to table.').'</p>'], ['color' => '#a1a1aa', 'font_family' => 'Plus Jakarta Sans', 'font_size' => '17']),
                                TF::widget('w_ub_ls', 'ti_local_search', [], ['theme_preset' => 'noir']),
                            ], ['vertical_align' => 'center']),
                            TF::col('col_ub_r', 45, [
                                TF::widget('w_ub_dc', 'dish_card', ['badge' => '#1 Ordered', 'title' => $isIt ? 'Chef Noir Smash Box' : 'Noir Signature Combo', 'price' => $isIt ? '€ 21,90' : '$22.50', 'description' => $isIt ? 'Selezione gourmet calda pronta in cucina in 12 minuti.' : 'Gourmet kitchen favorite freshly prepared in 12 minutes.', 'button_text' => $isIt ? 'Ordina Ora' : 'Order Now'], ['bg_color' => '#141416', 'text_color' => '#ffffff', 'badge_color' => '#27272a', 'border_color' => 'rgba(255,255,255,0.12)', 'border_radius' => '18'], ['css_class' => 'vb-tilt-card vb-reveal']),
                            ], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '32px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#09090b', 'color' => '#ffffff'], ['padding' => TF::pad('48', '16', '48', '16')]),
                        TF::section('sec_ub_pills', 'cols-1', [
                            TF::col('col_ub_pl', 100, [
                                TF::widget('w_ub_pills', 'html', ['html' => TF::cuisineStripHtml($cuisines, false, '#e4e4e7')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], [], ['padding' => TF::pad('24', '16', '12', '16')]),
                        TF::section('sec_ub_ti', 'cols-1', [
                            TF::col('col_ub_tf', 100, [
                                TF::widget('w_ub_tf', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Piatti Consigliati' : 'Handpicked for Tonight'], ['theme_preset' => 'modern_light']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('16', '16', '32', '16')]),
                        TF::section('sec_ub_app', 'cols-1', [
                            TF::col('col_ub_ap', 100, [
                                TF::widget('w_ub_app', 'html', ['html' => TF::appBannerHtml(
                                    $isIt ? 'Scarica l\'esperienza mobile sul tuo telefono' : 'There\'s more to love on your phone',
                                    $isIt ? 'Salva indirizzi multipli, riordina in un tocco e sblocca menu segreti.' : 'Save delivery spots, reorder favorites in one tap, and unlock secret menu drops.',
                                    '#09090b',
                                    '#ffffff',
                                    '#f4f4f5',
                                    '#09090b'
                                )]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('12', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 10. VELVET BURGUNDY & CHAMPAGNE CLUB (Lyra)
            array_merge(TF::meta('home_foodpanda_magenta', 'home', '#e5c19b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_fp_top', 'cols-1', [
                            TF::col('col_fp_b', 100, [
                                TF::widget('w_fp_pb', 'promo_banner', [
                                    'title' => $isIt ? 'Privilegio di Benvenuto -20% sul primo ordine diretto' : 'Private Guest Offer: 20% Off Your First Direct Order',
                                    'subtitle' => $isIt ? 'Copia il codice riservato e applicalo direttamente al checkout.' : 'Copy this guest invitation code and apply it straight at checkout.',
                                    'coupon_code' => 'LYRA20',
                                    'button_text' => $isIt ? 'Usa Ora' : 'Claim Deal',
                                    'button_url' => '/local/menus',
                                ], ['bg_color' => '#1d1015', 'text_color' => '#f8f1eb', 'accent_color' => '#e5c19b', 'border_color' => 'rgba(229,193,155,0.28)', 'border_radius' => '16']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#140b0e'], ['padding' => TF::pad('24', '16', '12', '16')]),
                        TF::section('sec_fp_hero', 'cols-1', [
                            TF::col('col_fp_h', 100, [
                                TF::widget('w_fp_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Inviti Riservati • Consegna Curata' : 'Private Dining Club • Curated Delivery',
                                    'title' => $isIt ? 'Alta cucina d\'autore e vantaggi esclusivi a casa tua.' : 'Cellar classics & signature plates delivered with grace.',
                                    'subtitle' => $isIt ? 'Menu completo, proposte degustazione per due e omaggi dedicati agli ospiti diretti.' : 'Explore seasonal tasting menus, curated pairings for two, and direct guest privileges.',
                                    'primary_text' => $isIt ? 'Scopri i Menu' : 'Browse Deals',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Verifica CAP' : 'Check Address',
                                    'secondary_url' => '#fp-search',
                                ], ['bg_color' => '#261219', 'text_color' => '#f8f1eb', 'accent_color' => '#e5c19b', 'border_radius' => '18', 'min_height' => '380']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#140b0e'], ['padding' => TF::pad('12', '16', '24', '16')]),
                        TF::section('sec_fp_srch', 'center-focus', [
                            TF::col('col_fp_sl', 20, []),
                            TF::col('col_fp_sc', 60, [
                                TF::widget('w_fp_ls', 'ti_local_search', ['wrapper_title' => $isIt ? 'Dove vuoi ricevere l\'ordine?' : 'Where should we deliver?'], ['theme_preset' => 'burgundy']),
                            ]),
                            TF::col('col_fp_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#140b0e', 'color' => '#f8f1eb'], ['padding' => TF::pad('28', '16', '20', '16'), 'css_id' => 'fp-search']),
                        TF::section('sec_fp_deals', 'cols-4', [
                            TF::col('col_fp_c1', 25, [TF::widget('w_fp_d1', 'dish_card', ['badge' => '-25%', 'title' => $isIt ? 'Double Burger Menu' : 'Double Smash Meal', 'price' => $isIt ? '€ 15,90' : '$16.90'], ['bg_color' => '#1d1015', 'text_color' => '#f8f1eb', 'badge_color' => '#e5c19b', 'border_color' => 'rgba(229,193,155,0.2)'], ['css_class' => 'vb-tilt-card'])]),
                            TF::col('col_fp_c2', 25, [TF::widget('w_fp_d2', 'dish_card', ['badge' => '2x1', 'title' => $isIt ? 'Duo Pizza Classica' : '2-for-1 Artisan Pizza', 'price' => $isIt ? '€ 18,50' : '$19.50'], ['bg_color' => '#1d1015', 'text_color' => '#f8f1eb', 'badge_color' => '#e5c19b', 'border_color' => 'rgba(229,193,155,0.2)'], ['css_class' => 'vb-tilt-card'])]),
                            TF::col('col_fp_c3', 25, [TF::widget('w_fp_d3', 'dish_card', ['badge' => 'CHEF', 'title' => $isIt ? 'Crispy Ramen Bowl' : 'Spicy Miso Ramen', 'price' => $isIt ? '€ 13,50' : '$14.00'], ['bg_color' => '#1d1015', 'text_color' => '#f8f1eb', 'badge_color' => '#e5c19b', 'border_color' => 'rgba(229,193,155,0.2)'], ['css_class' => 'vb-tilt-card'])]),
                            TF::col('col_fp_c4', 25, [TF::widget('w_fp_d4', 'dish_card', ['badge' => 'SWEET', 'title' => $isIt ? 'Cheesecake Box x2' : 'Dessert Duo Box', 'price' => $isIt ? '€ 9,90' : '$10.50'], ['bg_color' => '#1d1015', 'text_color' => '#f8f1eb', 'badge_color' => '#e5c19b', 'border_color' => 'rgba(229,193,155,0.2)'], ['css_class' => 'vb-tilt-card'])]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#140b0e', 'color' => '#f8f1eb'], ['padding' => TF::pad('12', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 11. ALABASTER SWISS EDITORIAL (Vela)
            array_merge(TF::meta('home_wolt_nordic', 'home', '#18181b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_wl_hero', 'cols-1', [
                            TF::col('col_wl_h', 100, [
                                TF::widget('w_wl_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Precisione Svizzera • Consegna Diretta' : 'Editorial Precision • Direct Delivery',
                                    'title' => $isIt ? 'Scopri e ordina il meglio della nostra cucina.' : 'Discover and get great food effortlessly.',
                                    'subtitle' => $isIt ? 'Interfaccia essenziale, tempi reali minuto per minuto e packaging termico curato in ogni dettaglio.' : 'Clean editorial browsing, hyper-accurate arrival times, and temperature-locked packaging.',
                                    'primary_text' => $isIt ? 'Apri il Menu' : 'Open Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Vedi Sedi' : 'Our Venues',
                                    'secondary_url' => '/locations',
                                ], ['bg_color' => '#18181b', 'text_color' => '#f7f5f0', 'accent_color' => '#c9a646', 'border_radius' => '20', 'min_height' => '400']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_wl_kpi', 'cols-1', [
                            TF::col('col_wl_kp', 100, [
                                TF::widget('w_wl_stat', 'html', ['html' => TF::statStripHtml([
                                    ['val' => '22–28 min', 'label' => $isIt ? 'Stima reale consegna' : 'Live courier ETA'],
                                    ['val' => '98.7%', 'label' => $isIt ? 'Ordini puntuali' : 'On-time arrival'],
                                    ['val' => '5.0 / 5', 'label' => $isIt ? 'Qualità imballo caldo' : 'Packaging score'],
                                    ['val' => 'Direct', 'label' => $isIt ? 'Prezzo ufficiale store' : 'Official store price'],
                                ], '#ffffff', '#18181b', '#18181b', '#e5e2dc')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('8', '16', '32', '16')]),
                        TF::section('sec_wl_ps', 'cols-1', [
                            TF::col('col_wl_ps', 100, [
                                TF::widget('w_wl_px', 'parallax_showcase', [
                                    'layout' => 'right',
                                    'kicker' => $isIt ? 'Dalla Cucina a Casa' : 'Kitchen Precision',
                                    'title' => $isIt ? 'Ogni piatto curato *come in sala*' : 'Every dish plated *with care*',
                                    'description' => $isIt ? 'Contenitori ecosostenibili, divisione caldo/freddo e preparazione espressa al ricevimento dell\'ordine.' : 'Eco-conscious insulated packaging, hot/cold separation, and freshly fired preparation when you tap order.',
                                    'button_text' => $isIt ? 'Ordina Adesso' : 'Order Now',
                                    'button_url' => '/local/menus',
                                ], ['bg_color' => '#141417', 'text_color' => '#f7f5f0', 'accent_color' => '#d4d4d8', 'border_color' => '#27272a', 'font_family' => 'Plus Jakarta Sans', 'parallax_strength' => '40']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_wl_ti', 'cols-1', [
                            TF::col('col_wl_tf', 100, [
                                TF::widget('w_wl_tf', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Selezione in Evidenza' : 'Featured Highlights'], ['theme_preset' => 'modern_light']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('16', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 12. OBSIDIAN & GOLD DIRECT EXPRESS (Antares)
            array_merge(TF::meta('home_doordash_express', 'home', '#c9a646'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_dd_hero', 'cols-1', [
                            TF::col('col_dd_h', 100, [
                                TF::widget('w_dd_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Consegna Gratuita per Ordini Diretti' : 'Zero Extra Fees on Direct Orders',
                                    'title' => $isIt ? 'I tuoi piatti preferiti, consegnati con puntualità.' : 'Your favorite cravings, delivered thoughtfully.',
                                    'subtitle' => $isIt ? 'Inserisci il tuo indirizzo e ricevi piatti caldi o prenota il tuo tavolo.' : 'Enter your address to start a warm delivery order or reserve a dining spot.',
                                    'primary_text' => $isIt ? 'Ordina Ora' : 'Order Now',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Catering & Box' : 'Group Catering',
                                    'secondary_url' => '/contact',
                                ], ['bg_color' => '#141417', 'text_color' => '#f8f6f0', 'accent_color' => '#c9a646', 'border_radius' => '18', 'min_height' => '390']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_dd_srch', 'center-focus', [
                            TF::col('col_dd_sl', 20, []),
                            TF::col('col_dd_sc', 60, [
                                TF::widget('w_dd_ls', 'ti_local_search', ['wrapper_title' => $isIt ? 'Verifica consegna nella tua via' : 'Check street delivery now'], ['theme_preset' => 'terracotta', 'bg_color' => '#ffffff', 'border_color' => '#e8ddd2']),
                            ]),
                            TF::col('col_dd_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('8', '16', '28', '16')]),
                        TF::section('sec_dd_perks', 'cols-3', [
                            TF::col('col_dd_p1', 33.333, [TF::widget('w_dd_ib1', 'icon_box', ['icon' => 'fa fa-bolt', 'title' => $isIt ? 'Consegna 25 Min' : 'Lightning Dispatch', 'description' => $isIt ? 'Preparazione immediata e consegna senza deviazioni.' : 'Direct kitchen-to-door routing with minimal wait time.'], ['icon_color' => '#b4532a', 'icon_bg' => 'rgba(180,83,42,0.10)'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            TF::col('col_dd_p2', 33.333, [TF::widget('w_dd_ib2', 'icon_box', ['icon' => 'fa fa-tags', 'title' => $isIt ? 'Promo Esclusive' : 'Direct Savings', 'description' => $isIt ? 'Bundle e sconti disponibili solo sul nostro store.' : 'Special family bundles and promo codes only on our site.'], ['icon_color' => '#b4532a', 'icon_bg' => 'rgba(180,83,42,0.10)'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            TF::col('col_dd_p3', 33.333, [TF::widget('w_dd_ib3', 'icon_box', ['icon' => 'fa fa-shield-alt', 'title' => $isIt ? 'Garanzia Caldo' : 'Freshness Guarantee', 'description' => $isIt ? 'Sigillo anti-apertura e temperatura controllata.' : 'Tamper-evident packaging sealed warm at the pass.'], ['icon_color' => '#b4532a', 'icon_bg' => 'rgba(180,83,42,0.10)'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('12', '16', '32', '16')]),
                        TF::section('sec_dd_revs', 'cols-1', [
                            TF::col('col_dd_rv', 100, [
                                TF::widget('w_dd_trv', 'ti_reviews', ['wrapper_title' => $isIt ? 'Recensioni Clienti Live' : 'Verified Diner Reviews'], ['theme_preset' => 'terracotta']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 13. SWEETGREEN BOTANICAL BOWLS
            array_merge(TF::meta('home_sweetgreen_bowl', 'home', '#1b4332'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_sg_mq', 'cols-1', [
                            TF::col('col_sg_mq', 100, [
                                TF::widget('w_sg_mq', 'marquee_bar', [
                                    'items' => $isIt
                                        ? "Ingredienti Bio di Stagione\nZero Zuccheri Raffinati\nPreparato Fresco Ogni Ora\n100% Packaging Compostabile"
                                        : "Seasonal Organic Produce\nRoasted Fresh Every Hour\nScratch-Made Dressings\n100% Compostable Bowls",
                                    'separator' => '🌿',
                                ], ['bg_color' => '#1b4332', 'text_color' => '#d8f3dc', 'border_color' => '#2d6a4f', 'speed' => '28', 'font_size' => '13']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], [], ['padding' => TF::pad('0', '0', '0', '0')]),
                        TF::section('sec_sg_hero', 'cols-1', [
                            TF::col('col_sg_h', 100, [
                                TF::widget('w_sg_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Nuovo Menu Raccolto Autunnale' : 'Seasonal Harvest Menu',
                                    'title' => $isIt ? 'Cibo vero, coltivato con cura e pronto in pochi minuti.' : 'Real food crafted from scratch, ready when you are.',
                                    'subtitle' => $isIt ? 'Bowl bilanciate, proteine alla griglia e condimenti preparati ogni mattina nella nostra cucina.' : 'Warm harvest bowls, crispy greens, and scratch dressings made every morning.',
                                    'primary_text' => $isIt ? 'Componi / Ordina' : 'Order Bowls',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'La Nostra Filiera' : 'Our Sourcing',
                                    'secondary_url' => '/about-us',
                                ], ['bg_color' => '#1b4332', 'text_color' => '#f4f1ea', 'accent_color' => '#95d5b2', 'border_radius' => '24', 'min_height' => '410']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#f4f1ea'], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_sg_bowls', 'cols-3', [
                            TF::col('col_sg_b1', 33.333, [TF::widget('w_sg_d1', 'dish_card', ['badge' => 'High Protein', 'title' => $isIt ? 'Harvest Crispy Chicken Bowl' : 'Harvest Chicken Bowl', 'price' => $isIt ? '€ 13,90' : '$14.95', 'description' => $isIt ? 'Cavolo nero massaggiato, riso integrale, patate dolci arrosto e vinaigrette al limone.' : 'Roasted sweet potatoes, wild rice, kale, warm chicken, and balsamic vinaigrette.'], ['bg_color' => '#ffffff', 'badge_color' => '#2d6a4f', 'border_color' => '#d8f3dc'])]),
                            TF::col('col_sg_b2', 33.333, [TF::widget('w_sg_d2', 'dish_card', ['badge' => 'Plant Based', 'title' => $isIt ? 'Avocado & Quinoa Lime' : 'Green Goddess Avocado', 'price' => $isIt ? '€ 12,50' : '$13.50', 'description' => $isIt ? 'Quinoa biologica, avocado fresco, ceci croccanti e crema alle erbe fini.' : 'Organic quinoa, smashed avocado, crispy chickpeas, and herb green goddess dressing.'], ['bg_color' => '#ffffff', 'badge_color' => '#40916c', 'border_color' => '#d8f3dc'])]),
                            TF::col('col_sg_b3', 33.333, [TF::widget('w_sg_d3', 'dish_card', ['badge' => 'Chef Pick', 'title' => $isIt ? 'Salmone Miso & Sesamo' : 'Miso Glazed Salmon Plate', 'price' => $isIt ? '€ 15,90' : '$16.50', 'description' => $isIt ? 'Filetto di salmone glassato al miso bianco, edamame e cetrioli marinati.' : 'Wild salmon with white miso glaze, edamame, pickled cucumber, and toasted sesame.'], ['bg_color' => '#ffffff', 'badge_color' => '#1b4332', 'border_color' => '#d8f3dc'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#f4f1ea'], ['padding' => TF::pad('12', '16', '48', '16')]),
                    ],
                ],
            ]),

            // 14. WOOD-FIRED PIZZERIA & SMASH BURGER 3D EMBER (Phoenix)
            array_merge(TF::meta('home_street_pizzeria_fire', 'home', '#d19a66'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_pf_hero', 'cols-1', [
                            TF::col('col_pf_h', 100, [
                                TF::widget('w_pf_three', 'three_hero', [
                                    'preset' => 'gold_embers',
                                    'badge' => $isIt ? 'Forno a Legna 480°C • Consegna Calda' : '480°C Wood-Fired Oven • Fresh Out Hot',
                                    'title' => $isIt ? 'Impasto 72h & *Fiamma* Viva' : '72h Sourdough & *Open* Flame',
                                    'subtitle' => $isIt ? 'Pizza contemporanea ad alta idratazione, smash burger alla piastra e birre artigianali a casa tua.' : 'High-hydration artisan pizza, seared smash burgers, and craft sodas straight to your door.',
                                    'primary_text' => $isIt ? 'Ordina Caldo Ora' : 'Order Hot Now',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Tavolo' : 'Book a Table',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#14110f', 'text_color' => '#f5efe6', 'accent_color' => '#d19a66', 'glow_color' => '#e59866', 'font_family' => 'Syne', 'min_height' => '540', 'border_radius' => '20']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#14110f'], ['padding' => TF::pad('24', '16', '16', '16')]),
                        TF::section('sec_pf_mq', 'cols-1', [
                            TF::col('col_pf_mq', 100, [
                                TF::widget('w_pf_mq', 'marquee_bar', [
                                    'items' => $isIt
                                        ? "Forno a Legna 480°C\nLievitazione Naturale 72 Ore\nConsegna Termica Garantita\nPromo Weekend -10%: FIRE10"
                                        : "480°C Wood-Fired Brick Oven\n72-Hour Natural Fermentation\nThermal Insulated Dispatch\nWeekend Code: FIRE10",
                                    'separator' => '•',
                                ], ['bg_color' => '#1c1714', 'text_color' => '#d19a66', 'border_color' => '#2e251e', 'speed' => '24', 'font_size' => '12']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], [], ['padding' => TF::pad('0', '0', '0', '0')]),
                        TF::section('sec_pf_ti', 'cols-1', [
                            TF::col('col_pf_tf', 100, [
                                TF::widget('w_pf_tf', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Dal Forno & Dalla Piastra' : 'Fresh From The Oven & Grill'], ['theme_preset' => 'espresso']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#14110f', 'color' => '#f5efe6'], ['padding' => TF::pad('32', '16', '52', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
