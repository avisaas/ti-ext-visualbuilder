<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

class TemplateLibrary
{
    public static function categories(): array
    {
        return [
            ['id' => 'all', 'label' => LangHelper::t('template_categories.all')],
            ['id' => 'home', 'label' => LangHelper::t('template_categories.home')],
            ['id' => 'menu', 'label' => LangHelper::t('template_categories.menu')],
            ['id' => 'reservation', 'label' => LangHelper::t('template_categories.reservation')],
            ['id' => 'cart_locations', 'label' => LangHelper::t('template_categories.cart_locations')],
            ['id' => 'contact_landing', 'label' => LangHelper::t('template_categories.contact_landing')],
            ['id' => 'header', 'label' => LangHelper::t('template_categories.header')],
            ['id' => 'footer', 'label' => LangHelper::t('template_categories.footer')],
        ];
    }

    public static function all(): array
    {
        $isIt = substr((string) app()->getLocale(), 0, 2) === 'it';
        $meta = fn (string $id, string $cat, string $accent): array => [
            'id' => $id,
            'name' => LangHelper::t("templates.{$id}.name"),
            'category' => $cat,
            'badge' => LangHelper::t("templates.{$id}.badge"),
            'accent' => $accent,
            'description' => LangHelper::t("templates.{$id}.desc"),
        ];

        return [
            // ================= HOME =================
            array_merge($meta('home_modern_bistro', 'home', '#142923'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hm_hero', 'cols-1', [
                            self::col('col_hm_hero', 100, [
                                self::widget('w_hm_hero', 'hero', [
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
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => self::pad('28', '16', '20', '16')]),
                        self::section('sec_hm_search', 'center-focus', [
                            self::col('col_hm_sl', 20, []),
                            self::col('col_hm_sc', 60, [
                                self::widget('w_hm_search', 'ti_local_search', ['wrapper_title' => $isIt ? 'Verifica la consegna nella tua zona' : 'Check delivery availability in your area']),
                            ]),
                            self::col('col_hm_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => self::pad('36', '16', '36', '16')]),
                        self::section('sec_hm_feat3', 'cols-3', [
                            self::col('col_hm_f1', 33.333, [self::widget('w_hm_ib1', 'icon_box', ['icon' => 'fa fa-leaf', 'title' => $isIt ? 'Ingredienti Freschi' : 'Fresh Ingredients', 'description' => $isIt ? 'Materie prime selezionate ogni mattina dai migliori fornitori locali.' : 'Handpicked seasonal produce sourced fresh every single morning.'])]),
                            self::col('col_hm_f2', 33.333, [self::widget('w_hm_ib2', 'icon_box', ['icon' => 'fa fa-motorcycle', 'title' => $isIt ? 'Consegna in 30 Min' : '30-Min Delivery', 'description' => $isIt ? 'Rider dedicati e packaging termico per piatti sempre caldi.' : 'Dedicated couriers and insulated packaging for hot, crisp dishes.'])]),
                            self::col('col_hm_f3', 33.333, [self::widget('w_hm_ib3', 'icon_box', ['icon' => 'fa fa-award', 'title' => $isIt ? 'Ordine Diretto' : 'Direct Ordering', 'description' => $isIt ? 'Prezzi trasparenti e vantaggi esclusivi ordinando dal sito ufficiale.' : 'Transparent prices and exclusive perks when you order direct.'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('40', '16', '24', '16')]),
                        self::section('sec_hm_tifeat', 'cols-1', [
                            self::col('col_hm_tf', 100, [
                                self::widget('w_hm_tf', 'ti_featured_items', ['wrapper_title' => $isIt ? 'I Piatti più Richiesti' : 'Customer Favorites']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('24', '16', '36', '16')]),
                        self::section('sec_hm_rev', 'cols-2', [
                            self::col('col_hm_r1', 50, [self::widget('w_hm_rv1', 'testimonial', ['quote' => $isIt ? 'Piatti curatissimi e consegna puntualissima, esperienza top!' : 'Outstanding dishes and super punctual delivery, truly top-notch!', 'author' => 'Sarah L.', 'role' => 'Google Review'])]),
                            self::col('col_hm_r2', 50, [self::widget('w_hm_rv2', 'testimonial', ['quote' => $isIt ? 'Ordinare online è semplicissimo e il menu è sempre aggiornato.' : 'Ordering online is effortless and the menu is always fresh and accurate.', 'author' => 'David P.', 'role' => $isIt ? 'Cliente abituale' : 'Regular Guest'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => self::pad('36', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('home_atelier_webgl', 'home', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_at_hero', 'cols-1', [
                            self::col('col_at_hero', 100, [
                                self::widget('w_at_three', 'three_hero', [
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
                        ], ['container' => 'boxed', 'gap' => '0px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => self::pad('20', '16', '20', '16')]),
                        self::section('sec_at_mq', 'cols-1', [
                            self::col('col_at_mq', 100, [
                                self::widget('w_at_mq', 'marquee_bar', [], ['bg_color' => '#140d0a', 'text_color' => '#e6c387', 'border_color' => '#cfa96c58', 'speed' => '24', 'font_size' => '13']),
                            ]),
                        ], ['container' => 'full', 'gap' => '0px'], ['background_type' => 'color', 'background_color' => '#140d0a'], ['padding' => self::pad('0', '0', '0', '0')]),
                        self::section('sec_at_ps', 'cols-1', [
                            self::col('col_at_ps', 100, [
                                self::widget('w_at_ps', 'parallax_showcase', [
                                    'layout' => 'left',
                                    'kicker' => $isIt ? 'Maestria • Atmosfera Serale' : 'Philosophy • Evening Craft',
                                    'title' => $isIt ? 'Vieni a *trovarci*' : 'Come discover our *table*',
                                    'description' => $isIt ? 'Ingredienti selezionati ogni giorno, tagli espressi al momento e un ambiente intimo illuminato da luci calde.' : 'Hand-selected seasonal ingredients, crisp precision cuts, and an intimate dining room bathed in warm candlelight.',
                                    'button_text' => $isIt ? 'Prenota un Tavolo' : 'Book Your Table',
                                    'button_url' => '/reservation',
                                ], ['bg_color' => '#190d0e', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'border_color' => '#cfa96c58', 'font_family' => 'Cormorant Garamond', 'parallax_strength' => '45', 'tilt_hover' => true, 'reveal_scroll' => true]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => self::pad('40', '16', '40', '16')]),
                        self::section('sec_at_feat', 'cols-1', [
                            self::col('col_at_ft', 100, [
                                self::widget('w_at_ti', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Selezione Signature' : 'Signature Selection'], ['bg_color' => '#180e0e', 'border_color' => '#cfa96c58', 'border_radius' => '16']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#100b09', 'color' => '#fcf2e4'], ['padding' => self::pad('16', '16', '56', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('home_neon_cyber_bistro', 'home', '#818cf8'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_kn_hero', 'cols-1', [
                            self::col('col_kn_hero', 100, [
                                self::widget('w_kn_three', 'three_hero', [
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
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0f172a'], ['padding' => self::pad('28', '16', '24', '16')]),
                        self::section('sec_kn_srch', 'center-focus', [
                            self::col('col_kn_sl', 20, []),
                            self::col('col_kn_sc', 60, [
                                self::widget('w_kn_ls', 'ti_local_search', ['wrapper_title' => $isIt ? 'Inserisci il tuo CAP o indirizzo' : 'Check instant delivery coverage'], ['bg_color' => 'rgba(30,41,59,0.72)', 'border_color' => 'rgba(129,140,248,0.35)', 'border_radius' => '16']),
                            ]),
                            self::col('col_kn_sr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#f8fafc'], ['padding' => self::pad('12', '16', '32', '16'), 'css_class' => 'vb-glass-card vb-tilt-card']),
                        self::section('sec_kn_cards', 'cols-3', [
                            self::col('col_kn_c1', 33.333, [self::widget('w_kn_ic1', 'icon_box', ['icon' => 'fa fa-bolt', 'title' => $isIt ? 'Consegna Lampo' : 'Express Dispatch', 'description' => $isIt ? 'Monitoraggio ordini in tempo reale dalla cucina a casa.' : 'Real-time order prep and thermal packaging to your door.'], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'title_color' => '#ffffff', 'icon_color' => '#818cf8', 'icon_bg' => 'rgba(129,140,248,0.16)', 'border_color' => '#334155'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            self::col('col_kn_c2', 33.333, [self::widget('w_kn_ic2', 'icon_box', ['icon' => 'fa fa-gem', 'title' => $isIt ? 'Qualità Signature' : 'Curated Quality', 'description' => $isIt ? 'Ricette contemporanee e ingredienti tracciati ogni giorno.' : 'Contemporary pairings and traceable daily ingredients.'], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'title_color' => '#ffffff', 'icon_color' => '#38bdf8', 'icon_bg' => 'rgba(56,189,248,0.16)', 'border_color' => '#334155'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                            self::col('col_kn_c3', 33.333, [self::widget('w_kn_ic3', 'icon_box', ['icon' => 'fa fa-calendar-check', 'title' => $isIt ? 'Tavoli in 1 Click' : 'Instant Tables', 'description' => $isIt ? 'Scegli data, orario e sala direttamente dal tuo smartphone.' : 'Pick date, time, and dining preferences in seconds.'], ['bg_color' => '#1e293b', 'text_color' => '#e2e8f0', 'title_color' => '#ffffff', 'icon_color' => '#a78bfa', 'icon_bg' => 'rgba(167,139,250,0.16)', 'border_color' => '#334155'], ['css_class' => 'vb-tilt-card vb-reveal'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#0f172a'], ['padding' => self::pad('12', '16', '36', '16')]),
                        self::section('sec_kn_feat', 'cols-1', [
                            self::col('col_kn_ft', 100, [
                                self::widget('w_kn_ti', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Piatti più Scelti' : 'Trending Menu Picks'], ['bg_color' => '#1e293b', 'border_color' => '#334155', 'border_radius' => '16']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#f8fafc'], ['padding' => self::pad('12', '16', '52', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('home_dark_luxury', 'home', '#0f172a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hdl_hero', 'cols-1', [
                            self::col('col_hdl_h', 100, [
                                self::widget('w_hdl_hero', 'hero', [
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
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#0f172a'], ['padding' => self::pad('36', '16', '36', '16')]),
                        self::section('sec_hdl_cards', 'cols-2', [
                            self::col('col_hdl_c1', 50, [
                                self::widget('w_hdl_dc1', 'dish_card', ['badge' => 'Chef Signature', 'title' => $isIt ? 'Menu Degustazione Oro' : 'Gold Tasting Menu', 'price' => '$48.00', 'description' => $isIt ? 'Un percorso completo tra antipasti, portate principali e dessert artigianale.' : 'A curated journey across starters, signature mains, and artisan dessert.'], ['bg_color' => '#1e293b', 'text_color' => '#f8fafc', 'badge_color' => '#ca8a04', 'border_color' => '#334155']),
                            ]),
                            self::col('col_hdl_c2', 50, [
                                self::widget('w_hdl_dc2', 'dish_card', ['badge' => $isIt ? 'Per 2 Persone' : 'For Two', 'title' => $isIt ? 'Luxury Box Serata' : 'Evening Sharing Box', 'price' => '$56.00', 'description' => $isIt ? 'Perfetto da condividere a casa con una selezione esclusiva dello chef.' : 'Crafted for sharing at home with an exclusive chef selection.'], ['bg_color' => '#1e293b', 'text_color' => '#f8fafc', 'badge_color' => '#ca8a04', 'border_color' => '#334155']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#f8fafc'], ['padding' => self::pad('16', '16', '48', '16')]),
                        self::section('sec_hdl_feat', 'cols-1', [
                            self::col('col_hdl_f', 100, [
                                self::widget('w_hdl_ti', 'ti_featured_items', ['wrapper_title' => $isIt ? 'Selezione del Giorno' : 'Today\'s Selection']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('40', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('home_fast_delivery', 'home', '#ff4900'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hfd_ban', 'cols-1', [
                            self::col('col_hfd_b', 100, [
                                self::widget('w_hfd_ban', 'promo_banner', [
                                    'title' => $isIt ? 'Ordina Online: -10% sul Primo Ordine!' : 'Order Online: 10% Off Your First Order!',
                                    'subtitle' => $isIt ? 'Valido su consegna a domicilio e ritiro in sede senza minimo d\'ordine.' : 'Valid on delivery and pickup orders with no minimum spend.',
                                    'coupon_code' => 'FIRST10',
                                    'button_text' => $isIt ? 'Vai al Menu' : 'Go to Menu',
                                    'button_url' => '/local/menus',
                                ]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => self::pad('24', '16', '16', '16')]),
                        self::section('sec_hfd_srch', 'cols-2', [
                            self::col('col_hfd_s1', 50, [
                                self::widget('w_hfd_h', 'heading', ['kicker' => $isIt ? 'Consegna Espressa' : 'Express Delivery', 'text' => $isIt ? 'Inserisci il tuo indirizzo e scopri cosa arriva in 30 minuti' : 'Enter your address and see what arrives in 30 minutes', 'tag' => 'h1'], ['font_size' => '38']),
                                self::widget('w_hfd_ls', 'ti_local_search', []),
                            ], ['vertical_align' => 'center']),
                            self::col('col_hfd_s2', 50, [
                                self::widget('w_hfd_dc', 'dish_card', ['badge' => $isIt ? 'Offerta Flash' : 'Flash Deal', 'title' => $isIt ? 'Combo Famiglia' : 'Family Feast Combo', 'price' => '$29.90']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#fff7ed'], ['padding' => self::pad('36', '16', '36', '16')]),
                        self::section('sec_hfd_faq', 'cols-1', [
                            self::col('col_hfd_fq', 100, [
                                self::widget('w_hfd_fqh', 'heading', ['text' => $isIt ? 'Domande Frequenti su Ordini e Consegne' : 'Ordering & Delivery FAQ', 'tag' => 'h3'], ['align' => 'center', 'font_size' => '28']),
                                self::widget('w_hfd_acc', 'accordion', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => self::pad('40', '16', '48', '16')]),
                    ],
                ],
            ]),

            // ================= MENU =================
            array_merge($meta('menus_classic_2col', 'menu', '#0284c7'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_mn_top', 'sidebar-right', [
                            self::col('col_mn_tl', 66.667, [self::widget('w_mn_lh', 'ti_local_header', [])]),
                            self::col('col_mn_tr', 33.333, [self::widget('w_mn_ff', 'ti_fulfillment', [])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '20px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#ffffff', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => self::pad('20', '16', '20', '16')]),
                        self::section('sec_mn_cats', 'cols-1', [
                            self::col('col_mn_c', 100, [self::widget('w_mn_cat', 'ti_category_list', [])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => self::pad('10', '16', '10', '16')]),
                        self::section('sec_mn_body', 'narrow-right', [
                            self::col('col_mn_items', 70, [self::widget('w_mn_list', 'ti_menu_items', [])]),
                            self::col('col_mn_cart', 30, [self::widget('w_mn_cart', 'ti_cart_box', [])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => self::pad('28', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('menus_promo_showcase', 'menu', '#7c3aed'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_mp_ban', 'cols-1', [
                            self::col('col_mp_b', 100, [
                                self::widget('w_mp_ban', 'promo_banner', [
                                    'title' => $isIt ? 'Ordina dal nostro sito: Consegna Gratuita sopra i 30€!' : 'Order Direct: Free Delivery Over $30!',
                                    'subtitle' => $isIt ? 'Approfitta anche dello sconto immediato inserendo il codice nel carrello.' : 'Apply this coupon code directly at checkout.',
                                    'coupon_code' => 'MENUWEB',
                                    'button_text' => '',
                                ], ['bg_color' => '#4f46e5']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], [], ['padding' => self::pad('20', '16', '12', '16')]),
                        self::section('sec_mp_head', 'sidebar-right', [
                            self::col('col_mp_hl', 66.667, [self::widget('w_mp_lh', 'ti_local_header', [])]),
                            self::col('col_mp_hr', 33.333, [self::widget('w_mp_ff', 'ti_fulfillment', [])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('12', '16', '16', '16')]),
                        self::section('sec_mp_cats', 'cols-1', [
                            self::col('col_mp_c', 100, [self::widget('w_mp_cat', 'ti_category_list', [])]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => self::pad('10', '16', '10', '16')]),
                        self::section('sec_mp_body', 'narrow-right', [
                            self::col('col_mp_items', 70, [self::widget('w_mp_list', 'ti_menu_items', [])]),
                            self::col('col_mp_cart', 30, [self::widget('w_mp_cart', 'ti_cart_box', [])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => self::pad('24', '16', '32', '16')]),
                        self::section('sec_mp_faq', 'cols-1', [
                            self::col('col_mp_fq', 100, [
                                self::widget('w_mp_fqh', 'heading', ['text' => $isIt ? 'Informazioni su Allergeni & Consegne' : 'Allergens & Delivery Info', 'tag' => 'h4'], ['font_size' => '22']),
                                self::widget('w_mp_acc', 'accordion', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => self::pad('32', '16', '44', '16')]),
                    ],
                ],
            ]),

            // ================= RESERVATION =================
            array_merge($meta('reservation_split', 'reservation', '#059669'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_rs_head', 'cols-1', [
                            self::col('col_rs_h', 100, [
                                self::widget('w_rs_hero', 'hero', [
                                    'layout' => 'centered',
                                    'badge' => $isIt ? 'Prenotazione Immediata' : 'Instant Table Booking',
                                    'title' => $isIt ? 'Riserva il tuo tavolo in pochi secondi' : 'Reserve your table in seconds',
                                    'subtitle' => $isIt ? 'Scegli data, numero di ospiti e fascia oraria per ricevere conferma istantanea.' : 'Select your date, party size, and time slot for instant confirmation.',
                                    'primary_text' => '',
                                    'secondary_text' => '',
                                ], ['bg_color' => '#064e3b', 'text_color' => '#ecfdf5', 'accent_color' => '#6ee7b7', 'min_height' => '230', 'border_radius' => '18']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => self::pad('28', '16', '20', '16')]),
                        self::section('sec_rs_body', 'sidebar-right', [
                            self::col('col_rs_form', 65, [
                                self::widget('w_rs_book', 'ti_booking', ['wrapper_title' => $isIt ? 'Dettagli della Prenotazione' : 'Reservation Details']),
                            ]),
                            self::col('col_rs_side', 35, [
                                self::widget('w_rs_info', 'info_box', ['title' => $isIt ? 'Orari Sala & Gruppi' : 'Dining Hours & Groups', 'items' => $isIt ? "Pranzo: 12:00 - 15:00\nCena: 19:00 - 23:30\nPer tavolate oltre 8 persone chiamaci direttamente." : "Lunch: 12:00 - 15:00\nDinner: 19:00 - 23:30\nFor parties over 8 guests, please call us directly."]),
                                self::widget('w_rs_map', 'map', [], ['height' => '260']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => self::pad('16', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('reservation_events', 'reservation', '#b45309'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_re_top', 'cols-1', [
                            self::col('col_re_t', 100, [
                                self::widget('w_re_h', 'heading', ['kicker' => $isIt ? 'Esperienza in Sala' : 'Dining Experience', 'text' => $isIt ? 'Scegli l\'atmosfera perfetta per la tua serata' : 'Choose the perfect setting for your evening', 'tag' => 'h1'], ['align' => 'center', 'font_size' => '38']),
                                self::widget('w_re_p', 'text', ['html' => $isIt ? '<p>Dalla sala principale al tavolo chef o al dehors estivo: prenota online con conferma automatica.</p>' : '<p>From our main dining room to the outdoor terrace or private lounge: book online with instant confirmation.</p>'], ['align' => 'center']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#fffbeb'], ['padding' => self::pad('40', '16', '28', '16')]),
                        self::section('sec_re_rooms', 'cols-3', [
                            self::col('col_re_1', 33.333, [self::widget('w_re_ib1', 'icon_box', ['icon' => 'fa fa-wine-glass-alt', 'title' => $isIt ? 'Sala Principale' : 'Main Dining Room', 'description' => $isIt ? 'Atmosfera intima con luci calde e servizio al tavolo curato.' : 'Warm lighting, intimate seating, and attentive table service.'])]),
                            self::col('col_re_2', 33.333, [self::widget('w_re_ib2', 'icon_box', ['icon' => 'fa fa-sun', 'title' => $isIt ? 'Dehors / Terrazza' : 'Outdoor Patio', 'description' => $isIt ? 'Tavoli all\'aperto ideali per cene estive e aperitivi.' : 'Open-air tables ideal for sunset dinners and cocktails.'])]),
                            self::col('col_re_3', 33.333, [self::widget('w_re_ib3', 'icon_box', ['icon' => 'fa fa-users', 'title' => $isIt ? 'Sala Privata Eventi' : 'Private Events Room', 'description' => $isIt ? 'Spazio riservato fino a 24 ospiti per compleanni e cene aziendali.' : 'Private lounge for up to 24 guests for celebrations and corporate dinners.'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('28', '16', '24', '16')]),
                        self::section('sec_re_book', 'center-focus', [
                            self::col('col_re_bl', 15, []),
                            self::col('col_re_bc', 70, [self::widget('w_re_bk', 'ti_booking', ['wrapper_title' => $isIt ? 'Prenota il tuo Tavolo' : 'Book Your Table'])]),
                            self::col('col_re_br', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => self::pad('20', '16', '48', '16')]),
                    ],
                ],
            ]),

            // ================= CART & LOCATIONS =================
            array_merge($meta('cart_upsell', 'cart_locations', '#ea580c'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_cu_top', 'center-focus', [
                            self::col('col_cu_l', 20, []),
                            self::col('col_cu_c', 60, [
                                self::widget('w_cu_lh', 'ti_local_header', []),
                                self::widget('w_cu_cb', 'ti_cart_box', ['wrapper_title' => $isIt ? 'Il tuo Ordine' : 'Your Order']),
                            ]),
                            self::col('col_cu_r', 20, []),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('32', '16', '32', '16')]),
                        self::section('sec_cu_up', 'cols-2', [
                            self::col('col_cu_u1', 50, [self::widget('w_cu_d1', 'dish_card', ['badge' => $isIt ? 'Abbinamento' : 'Pairing', 'title' => $isIt ? 'Dolce Artigianale della Casa' : 'House Artisan Dessert', 'price' => '$6.50', 'button_text' => $isIt ? 'Aggiungi dal Menu' : 'Add from Menu'])]),
                            self::col('col_cu_u2', 50, [self::widget('w_cu_d2', 'dish_card', ['badge' => 'Drink', 'title' => $isIt ? 'Bibita / Birra Artigianale' : 'Craft Soda / Beer', 'price' => '$5.00', 'button_text' => $isIt ? 'Aggiungi dal Menu' : 'Add from Menu'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => self::pad('32', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('locations_finder', 'cart_locations', '#0f766e'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_lf_top', 'cols-1', [
                            self::col('col_lf_t', 100, [
                                self::widget('w_lf_h', 'heading', ['kicker' => $isIt ? 'I Nostri Ristoranti' : 'Our Locations', 'text' => $isIt ? 'Trova il locale più vicino a te' : 'Find a restaurant near you', 'tag' => 'h1'], ['align' => 'center', 'font_size' => '36']),
                                self::widget('w_lf_srch', 'ti_local_search', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f0fdfa'], ['padding' => self::pad('36', '16', '32', '16')]),
                        self::section('sec_lf_body', 'sidebar-right', [
                            self::col('col_lf_list', 60, [self::widget('w_lf_ll', 'ti_location_list', [])]),
                            self::col('col_lf_map', 40, [self::widget('w_lf_m', 'map', [], ['height' => '420'])]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => self::pad('32', '16', '48', '16')]),
                    ],
                ],
            ]),

            // ================= CONTACT & LANDING =================
            array_merge($meta('contact_page', 'contact_landing', '#2563eb'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_c_top', 'cols-2', [
                            self::col('col_c_1', 45, [
                                self::widget('w_c_info', 'info_box', []),
                                self::widget('w_c_map', 'map', []),
                            ]),
                            self::col('col_c_2', 55, [
                                self::widget('w_c_form', 'ti_contact', ['wrapper_title' => $isIt ? 'Scrivici un messaggio' : 'Send us a message']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], [], ['padding' => self::pad('40', '16', '36', '16')]),
                        self::section('sec_c_faq', 'cols-1', [
                            self::col('col_c_fq', 100, [
                                self::widget('w_c_fqh', 'heading', ['text' => $isIt ? 'Domande Frequenti' : 'Frequently Asked Questions', 'tag' => 'h3'], ['font_size' => '26']),
                                self::widget('w_c_acc', 'accordion', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => self::pad('32', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('landing_story', 'contact_landing', '#be123c'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_ls_hero', 'cols-1', [
                            self::col('col_ls_h', 100, [
                                self::widget('w_ls_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'La Nostra Storia dal 2015' : 'Our Story Since 2015',
                                    'title' => $isIt ? 'Passione, tradizione e cucina espressa ogni giorno' : 'Passion, craft, and fresh cooking every single day',
                                    'subtitle' => $isIt ? 'Crediamo nelle materie prime autentiche, nella lavorazione artigianale e nell\'accoglienza.' : 'We believe in honest ingredients, handmade recipes, and warm hospitality.',
                                    'primary_text' => $isIt ? 'Scopri il Menu' : 'Explore Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Contattaci' : 'Contact Us',
                                    'secondary_url' => '/contact',
                                ], ['bg_color' => '#881337', 'text_color' => '#fff1f2', 'accent_color' => '#fda4af', 'min_height' => '360']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('28', '16', '24', '16')]),
                        self::section('sec_ls_val', 'cols-3', [
                            self::col('col_ls_v1', 33.333, [self::widget('w_ls_ib1', 'icon_box', ['icon' => 'fa fa-heart', 'title' => $isIt ? 'Ricette Artigianali' : 'Handmade Recipes', 'description' => $isIt ? 'Ogni preparazione nasce nella nostra cucina, senza compromessi.' : 'Every dish is crafted in our kitchen from scratch with zero shortcuts.'])]),
                            self::col('col_ls_v2', 33.333, [self::widget('w_ls_ib2', 'icon_box', ['icon' => 'fa fa-seedling', 'title' => $isIt ? 'Filiera Controllata' : 'Local Sourcing', 'description' => $isIt ? 'Collaboriamo con produttori selezionati per qualità e stagionalità.' : 'We partner with trusted local growers for peak quality and seasonality.'])]),
                            self::col('col_ls_v3', 33.333, [self::widget('w_ls_ib3', 'icon_box', ['icon' => 'fa fa-smile', 'title' => $isIt ? 'Ospitalità' : 'Hospitality First', 'description' => $isIt ? 'Ti accogliamo in sala o portiamo la stessa cura direttamente a casa tua.' : 'Enjoy our care in the dining room or delivered hot right to your table.'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => self::pad('24', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('landing_atelier_event', 'contact_landing', '#9f1239'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_lae_top', 'cols-1', [
                            self::col('col_lae_top', 100, [
                                self::widget('w_lae_three', 'three_hero', [
                                    'preset' => 'aurora_mesh',
                                    'badge' => $isIt ? 'Serata Esclusiva • Posti Limitati' : 'Exclusive Tasting • Limited Seating',
                                    'title' => $isIt ? 'Menu *Degustazione* & Eventi' : 'Signature *Tasting* Nights',
                                    'subtitle' => $isIt ? 'Un percorso sensoriale guidato dallo chef tra abbinamenti rari e atmosfera immersiva.' : 'A multi-course chef experience with curated pairings and immersive ambiance.',
                                    'primary_text' => $isIt ? 'Prenota Ora' : 'Reserve Seats',
                                    'primary_url' => '#book',
                                    'secondary_text' => $isIt ? 'Scopri il Menu' : 'Browse Menu',
                                    'secondary_url' => '/local/menus',
                                ], ['bg_color' => '#100b09', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'glow_color' => '#e6c387', 'font_family' => 'Cormorant Garamond', 'min_height' => '460']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => self::pad('24', '16', '24', '16')]),
                        self::section('sec_lae_ps', 'cols-1', [
                            self::col('col_lae_ps', 100, [
                                self::widget('w_lae_ps', 'parallax_showcase', [
                                    'layout' => 'left',
                                    'kicker' => $isIt ? 'Esperienza Guidata' : 'Curated Evenings',
                                    'title' => $isIt ? 'Una serata da *ricordare*' : 'An evening to *remember*',
                                    'description' => $isIt ? 'Scegli data, orario e numero di ospiti qui sotto per assicurarti il tavolo migliore.' : 'Select your date, time, and guest count below to lock in our chef tasting room.',
                                    'button_text' => $isIt ? 'Vai alla Prenotazione' : 'Jump to Booking',
                                    'button_url' => '#book',
                                ], ['bg_color' => '#190d0e', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'border_color' => '#cfa96c58', 'font_family' => 'Cormorant Garamond', 'parallax_strength' => '55', 'tilt_hover' => true, 'reveal_scroll' => true]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => self::pad('16', '16', '28', '16')]),
                        self::section('sec_lae_bk', 'center-focus', [
                            self::col('col_lae_bl', 20, []),
                            self::col('col_lae_bc', 60, [
                                self::widget('w_lae_book', 'ti_booking', ['wrapper_title' => $isIt ? 'Conferma la tua Prenotazione' : 'Confirm Your Table'], ['bg_color' => '#ffffff', 'border_radius' => '16']),
                            ]),
                            self::col('col_lae_br', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => self::pad('24', '16', '52', '16'), 'css_id' => 'book']),
                    ],
                ],
            ]),

            // ================= HEADER =================
            array_merge($meta('header_atelier_floating', 'header', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hat_1', 'center-focus', [
                            self::col('col_hat_1', 20, [self::widget('w_hat_logo', 'site_logo', [], ['text_color' => '#fcf2e4', 'font_size' => '20'])], ['vertical_align' => 'center']),
                            self::col('col_hat_2', 60, [self::widget('w_hat_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#e2d2be', 'gap' => '34', 'font_size' => '13', 'font_weight' => '500'])], ['vertical_align' => 'center']),
                            self::col('col_hat_3', 20, [self::widget('w_hat_cta', 'button', ['text' => ($isIt ? 'Prenota' : 'Reserve').' ↗', 'url' => '/reservation'], ['align' => 'right', 'bg_color' => 'transparent', 'text_color' => '#e6c387', 'border_color' => '#cfa96c58', 'border_width' => '1', 'border_radius' => '4', 'padding_y' => '9', 'padding_x' => '18', 'font_size' => '13'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#100b09', 'color' => '#fcf2e4', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#cfa96c58'], ['padding' => self::pad('16', '20', '16', '20'), 'css_class' => 'vb-atelier-nav']),
                    ],
                ],
            ]),

            array_merge($meta('header_frosted_glass', 'header', '#0ea5e9'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hfg_1', 'center-focus', [
                            self::col('col_hfg_1', 22, [self::widget('w_hfg_logo', 'site_logo', [], ['text_color' => '#0f172a', 'height' => '46'])], ['vertical_align' => 'center']),
                            self::col('col_hfg_2', 56, [self::widget('w_hfg_nav', 'nav_menu', ['mode' => 'ti_nav', 'ti_menu_code' => 'main-menu'], ['align' => 'center', 'link_color' => '#0f172a', 'gap' => '18', 'font_size' => '15', 'font_weight' => '500'])], ['vertical_align' => 'center']),
                            self::col('col_hfg_3', 22, [self::widget('w_hfg_cta', 'button', ['text' => $isIt ? 'Ordina dal Menu →' : 'Order Menu →', 'url' => '/local/menus'], ['align' => 'right', 'border_radius' => '10', 'padding_y' => '10', 'padding_x' => '18', 'font_size' => '14'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => 'rgba(255, 255, 255, 0.88)', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => self::pad('12', '16', '12', '16'), 'css_class' => 'vb-glass-nav']),
                    ],
                ],
            ]),

            array_merge($meta('header_clean', 'header', '#6366f1'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hdr_1', 'center-focus', [
                            self::col('col_hdr_1', 25, [self::widget('w_hdr_logo', 'site_logo', [])], ['vertical_align' => 'center']),
                            self::col('col_hdr_2', 55, [self::widget('w_hdr_nav', 'nav_menu', ['mode' => 'ti_nav', 'ti_menu_code' => 'main-menu'], ['align' => 'center'])], ['vertical_align' => 'center']),
                            self::col('col_hdr_3', 20, [self::widget('w_hdr_cta', 'button', ['text' => $isIt ? 'Ordina Ora' : 'Order Now', 'url' => '/local/menus'], ['align' => 'right', 'padding_y' => '9', 'padding_x' => '18'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#ffffff', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => self::pad('12', '16', '12', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('header_dark_luxury', 'header', '#142923'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_hdl_hdr', 'center-focus', [
                            self::col('col_hdl_h1', 25, [self::widget('w_hdl_hlogo', 'site_logo', [], ['text_color' => '#ffffff'])], ['vertical_align' => 'center']),
                            self::col('col_hdl_h2', 55, [self::widget('w_hdl_hnav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links')], ['align' => 'center', 'link_color' => '#f8fafc'])], ['vertical_align' => 'center']),
                            self::col('col_hdl_h3', 20, [self::widget('w_hdl_hcta', 'button', ['text' => $isIt ? 'Prenota Tavolo' : 'Book a Table', 'url' => '/reservation'], ['align' => 'right', 'bg_color' => '#efd18f', 'text_color' => '#142923', 'padding_y' => '9', 'padding_x' => '18'])], ['vertical_align' => 'center']),
                        ], ['container' => 'boxed', 'gap' => '16px', 'align_items' => 'center'], ['background_type' => 'color', 'background_color' => '#142923', 'color' => '#ffffff'], ['padding' => self::pad('14', '16', '14', '16')]),
                    ],
                ],
            ]),

            // ================= FOOTER =================
            array_merge($meta('footer_3col', 'footer', '#0f172a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_ftr_1', 'cols-3', [
                            self::col('col_ftr_1', 35, [
                                self::widget('w_ftr_logo', 'site_logo', ['text_fallback' => $isIt ? 'Il Nostro Ristorante' : 'Our Restaurant'], ['text_color' => '#ffffff']),
                                self::widget('w_ftr_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['color' => '#cbd5e1', 'font_size' => '14']),
                                self::widget('w_ftr_soc', 'social_links', [], ['bg_color' => 'rgba(255,255,255,0.1)', 'icon_color' => '#ffffff']),
                            ]),
                            self::col('col_ftr_2', 30, [
                                self::widget('w_ftr_h2', 'heading', ['text' => $isIt ? 'Link Utili' : 'Quick Links', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '18']),
                                self::widget('w_ftr_nav', 'nav_menu', ['mode' => 'ti_nav', 'ti_menu_code' => 'footer-menu', 'orientation' => 'vertical'], ['align' => 'left', 'link_color' => '#cbd5e1']),
                            ]),
                            self::col('col_ftr_3', 35, [
                                self::widget('w_ftr_h3', 'heading', ['text' => $isIt ? 'Resta Aggiornato' : 'Stay Updated', 'tag' => 'h5'], ['color' => '#ffffff', 'font_size' => '18']),
                                self::widget('w_ftr_news', 'ti_newsletter', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], ['background_type' => 'color', 'background_color' => '#0f172a', 'color' => '#e2e8f0'], ['padding' => self::pad('48', '16', '40', '16')]),
                    ],
                ],
            ]),

            array_merge($meta('footer_minimal_light', 'footer', '#64748b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        self::section('sec_fml_1', 'cols-3', [
                            self::col('col_fml_1', 35, [
                                self::widget('w_fml_logo', 'site_logo', []),
                                self::widget('w_fml_txt', 'text', ['html' => '<p>'.e(LangHelper::t('defaults.site_desc')).'</p>'], ['font_size' => '14']),
                                self::widget('w_fml_soc', 'social_links', []),
                            ]),
                            self::col('col_fml_2', 30, [
                                self::widget('w_fml_h2', 'heading', ['text' => $isIt ? 'Navigazione' : 'Navigation', 'tag' => 'h5'], ['font_size' => '17']),
                                self::widget('w_fml_nav', 'nav_menu', ['mode' => 'custom', 'links' => LangHelper::t('defaults.nav_links'), 'orientation' => 'vertical'], ['align' => 'left']),
                            ]),
                            self::col('col_fml_3', 35, [
                                self::widget('w_fml_info', 'info_box', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f8fafc', 'border_style' => 'solid', 'border_width' => '1', 'border_color' => '#e2e8f0'], ['padding' => self::pad('40', '16', '36', '16')]),
                    ],
                ],
            ]),
        ];
    }

    private static function pad(string $t, string $r, string $b, string $l): array
    {
        return ['top' => $t, 'right' => $r, 'bottom' => $b, 'left' => $l, 'unit' => 'px'];
    }

    private static function section(string $id, string $layout, array $columns, array $settings = [], array $style = [], array $advanced = []): array
    {
        return [
            'id' => $id,
            'layout' => $layout,
            'settings' => array_merge(['container' => 'boxed', 'max_width' => '', 'gap' => '20px', 'align_items' => 'stretch'], $settings),
            'style' => array_merge(['background_type' => 'none', 'background_color' => '', 'border_style' => 'none', 'border_width' => '0', 'border_color' => '#e2e8f0', 'border_radius' => '0px', 'shadow' => 'none'], $style),
            'advanced' => array_merge(WidgetCatalog::defaultAdvanced(), $advanced),
            'columns' => $columns,
        ];
    }

    private static function col(string $id, float $width, array $widgets, array $settings = []): array
    {
        return [
            'id' => $id,
            'width' => $width,
            'settings' => array_merge(['vertical_align' => 'flex-start'], $settings),
            'style' => ['background_color' => '', 'border_style' => 'none', 'border_width' => '0', 'border_color' => '#e2e8f0', 'border_radius' => '0px', 'shadow' => 'none'],
            'advanced' => WidgetCatalog::defaultAdvanced(),
            'widgets' => $widgets,
        ];
    }

    private static function widget(string $id, string $type, array $content = [], array $style = [], array $advanced = []): array
    {
        $catalog = WidgetCatalog::widgets();
        $defs = $catalog[$type]['defaults'] ?? ['content' => [], 'style' => [], 'advanced' => WidgetCatalog::defaultAdvanced()];

        return [
            'id' => $id,
            'type' => $type,
            'content' => array_merge($defs['content'], $content),
            'style' => array_merge($defs['style'], $style),
            'advanced' => array_merge($defs['advanced'], $advanced),
        ];
    }
}
