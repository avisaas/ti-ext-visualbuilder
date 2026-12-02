<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class ContactLandingTemplates
{
    public static function all(bool $isIt): array
    {
        return [
            array_merge(TF::meta('contact_page', 'contact_landing', '#2563eb'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_c_top', 'cols-2', [
                            TF::col('col_c_1', 45, [
                                TF::widget('w_c_info', 'info_box', []),
                                TF::widget('w_c_map', 'map', []),
                            ]),
                            TF::col('col_c_2', 55, [
                                TF::widget('w_c_form', 'ti_contact', ['wrapper_title' => $isIt ? 'Scrivici un messaggio' : 'Send us a message']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '28px'], [], ['padding' => TF::pad('40', '16', '36', '16')]),
                        TF::section('sec_c_faq', 'cols-1', [
                            TF::col('col_c_fq', 100, [
                                TF::widget('w_c_fqh', 'heading', ['text' => $isIt ? 'Domande Frequenti' : 'Frequently Asked Questions', 'tag' => 'h3'], ['font_size' => '26']),
                                TF::widget('w_c_acc', 'accordion', []),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f8fafc'], ['padding' => TF::pad('32', '16', '44', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('landing_story', 'contact_landing', '#be123c'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ls_hero', 'cols-1', [
                            TF::col('col_ls_h', 100, [
                                TF::widget('w_ls_hero', 'hero', [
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
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_ls_val', 'cols-3', [
                            TF::col('col_ls_v1', 33.333, [TF::widget('w_ls_ib1', 'icon_box', ['icon' => 'fa fa-heart', 'title' => $isIt ? 'Ricette Artigianali' : 'Handmade Recipes', 'description' => $isIt ? 'Ogni preparazione nasce nella nostra cucina, senza compromessi.' : 'Every dish is crafted in our kitchen from scratch with zero shortcuts.'])]),
                            TF::col('col_ls_v2', 33.333, [TF::widget('w_ls_ib2', 'icon_box', ['icon' => 'fa fa-seedling', 'title' => $isIt ? 'Filiera Controllata' : 'Local Sourcing', 'description' => $isIt ? 'Collaboriamo con produttori selezionati per qualità e stagionalità.' : 'We partner with trusted local growers for peak quality and seasonality.'])]),
                            TF::col('col_ls_v3', 33.333, [TF::widget('w_ls_ib3', 'icon_box', ['icon' => 'fa fa-smile', 'title' => $isIt ? 'Ospitalità' : 'Hospitality First', 'description' => $isIt ? 'Ti accogliamo in sala o portiamo la stessa cura direttamente a casa tua.' : 'Enjoy our care in the dining room or delivered hot right to your table.'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('24', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('landing_atelier_event', 'contact_landing', '#9f1239'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_lae_top', 'cols-1', [
                            TF::col('col_lae_top', 100, [
                                TF::widget('w_lae_three', 'three_hero', [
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
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('24', '16', '24', '16')]),
                        TF::section('sec_lae_ps', 'cols-1', [
                            TF::col('col_lae_ps', 100, [
                                TF::widget('w_lae_ps', 'parallax_showcase', [
                                    'layout' => 'left',
                                    'kicker' => $isIt ? 'Esperienza Guidata' : 'Curated Evenings',
                                    'title' => $isIt ? 'Una serata da *ricordare*' : 'An evening to *remember*',
                                    'description' => $isIt ? 'Scegli data, orario e numero di ospiti qui sotto per assicurarti il tavolo migliore.' : 'Select your date, time, and guest count below to lock in our chef tasting room.',
                                    'button_text' => $isIt ? 'Vai alla Prenotazione' : 'Jump to Booking',
                                    'button_url' => '#book',
                                ], ['bg_color' => '#190d0e', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'border_color' => '#cfa96c58', 'font_family' => 'Cormorant Garamond', 'parallax_strength' => '55', 'tilt_hover' => true, 'reveal_scroll' => true]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('16', '16', '28', '16')]),
                        TF::section('sec_lae_bk', 'center-focus', [
                            TF::col('col_lae_bl', 20, []),
                            TF::col('col_lae_bc', 60, [
                                TF::widget('w_lae_book', 'ti_booking', ['wrapper_title' => $isIt ? 'Conferma la tua Prenotazione' : 'Confirm Your Table'], ['theme_preset' => 'atelier_gold']),
                            ]),
                            TF::col('col_lae_br', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('24', '16', '52', '16'), 'css_id' => 'book']),
                    ],
                ],
            ]),

            array_merge(TF::meta('landing_foodpanda_pro_pass', 'contact_landing', '#e5c19b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_lfp_hero', 'cols-1', [
                            TF::col('col_lfp_h', 100, [
                                TF::widget('w_lfp_hero', 'hero', [
                                    'layout' => 'centered',
                                    'badge' => 'VIP CLUB • PRIVATE PRIVILEGES',
                                    'title' => $isIt ? 'Sblocca Consegne Gratis & Privilegi fino al -30%' : 'Unlock Free Delivery & Up To 30% Off Weekly',
                                    'subtitle' => $isIt ? 'Ordina direttamente dal nostro sito ufficiale e accumula vantaggi immediati su ogni piatto.' : 'Order direct from our store to unlock member-only coupons, free delivery thresholds, and VIP perks.',
                                    'primary_text' => $isIt ? 'Attiva Promo Menu' : 'Browse Member Deals',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => '',
                                ], ['bg_color' => '#261219', 'text_color' => '#f8f1eb', 'accent_color' => '#e5c19b', 'min_height' => '360', 'border_radius' => '20']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#140b0e'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_lfp_kpi', 'cols-1', [
                            TF::col('col_lfp_k', 100, [
                                TF::widget('w_lfp_stat', 'html', ['html' => TF::statStripHtml([
                                    ['val' => '0 €', 'label' => $isIt ? 'Consegna sopra €25' : 'Delivery fee $25+'],
                                    ['val' => '-20%', 'label' => $isIt ? 'Codice benvenuto diretto' : 'First direct coupon'],
                                    ['val' => '2x', 'label' => $isIt ? 'Priorità in cucina' : 'Priority kitchen queue'],
                                    ['val' => '365d', 'label' => $isIt ? 'Offerte settimanali attive' : 'Weekly coupon drops'],
                                ], '#1d1015', '#f8f1eb', '#e5c19b', 'rgba(229,193,155,0.22)')]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#140b0e'], ['padding' => TF::pad('8', '16', '24', '16')]),
                        TF::section('sec_lfp_ban', 'cols-1', [
                            TF::col('col_lfp_b', 100, [
                                TF::widget('w_lfp_pb', 'promo_banner', ['title' => $isIt ? 'Coupon VIP della Settimana' : 'This Week\'s VIP Voucher', 'subtitle' => $isIt ? 'Copia il codice e incollalo nel carrello!' : 'Copy the voucher code below at checkout!', 'coupon_code' => 'VIPCLUB20', 'button_text' => $isIt ? 'Vai al Menu' : 'Order Now'], ['bg_color' => '#261219', 'text_color' => '#f8f1eb', 'accent_color' => '#e5c19b', 'border_color' => 'rgba(229,193,155,0.28)']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#140b0e'], ['padding' => TF::pad('20', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('landing_doordash_catering', 'contact_landing', '#b4532a'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_ldc_hero', 'cols-1', [
                            TF::col('col_ldc_h', 100, [
                                TF::widget('w_ldc_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Catering Aziendale & Eventi' : 'Corporate & Event Catering',
                                    'title' => $isIt ? 'Pranzi in ufficio & eventi con consegna puntuale garantita.' : 'Office lunches & event feasts delivered hot on schedule.',
                                    'subtitle' => $isIt ? 'Packaging termico etichettato per ogni ospite, fatturazione rapida e menu dedicati da 10 a 200 persone.' : 'Individually labeled thermal boxes, corporate invoicing, and tailored trays for 10 to 200 guests.',
                                    'primary_text' => $isIt ? 'Richiedi Preventivo' : 'Request Quote',
                                    'primary_url' => '#catering-form',
                                    'secondary_text' => $isIt ? 'Vedi Menu' : 'Browse Menu',
                                    'secondary_url' => '/local/menus',
                                ], ['bg_color' => '#14110f', 'text_color' => '#f5efe6', 'accent_color' => '#d19a66', 'min_height' => '390', 'border_radius' => '18']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_ldc_pkgs', 'cols-3', [
                            TF::col('col_ldc_p1', 33.333, [TF::widget('w_ldc_d1', 'dish_card', ['badge' => '10+ Pax', 'title' => $isIt ? 'Executive Lunch Box' : 'Executive Office Box', 'price' => $isIt ? 'da € 16/pax' : 'from $17/pp', 'button_text' => $isIt ? 'Richiedi' : 'Inquire', 'button_url' => '#catering-form'], ['badge_color' => '#b4532a', 'border_color' => '#e8ddd2'], ['css_class' => 'vb-tilt-card'])]),
                            TF::col('col_ldc_p2', 33.333, [TF::widget('w_ldc_d2', 'dish_card', ['badge' => '25+ Pax', 'title' => $isIt ? 'Team Feast & Finger Food' : 'Team Platter Feast', 'price' => $isIt ? 'da € 19/pax' : 'from $21/pp', 'button_text' => $isIt ? 'Richiedi' : 'Inquire', 'button_url' => '#catering-form'], ['badge_color' => '#8c3f20', 'border_color' => '#e8ddd2'], ['css_class' => 'vb-tilt-card'])]),
                            TF::col('col_ldc_p3', 33.333, [TF::widget('w_ldc_d3', 'dish_card', ['badge' => '50+ Pax', 'title' => $isIt ? 'Aperitivo & Buffet Completo' : 'Full Event Reception', 'price' => $isIt ? 'Su misura' : 'Custom Quote', 'button_text' => $isIt ? 'Richiedi' : 'Inquire', 'button_url' => '#catering-form'], ['badge_color' => '#18181b', 'border_color' => '#e8ddd2'], ['css_class' => 'vb-tilt-card'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('12', '16', '28', '16')]),
                        TF::section('sec_ldc_form', 'center-focus', [
                            TF::col('col_ldc_fl', 20, []),
                            TF::col('col_ldc_fc', 60, [TF::widget('w_ldc_ct', 'ti_contact', ['wrapper_title' => $isIt ? 'Preventivo Catering in 24h' : 'Get Your Catering Quote Within 24h'], ['theme_preset' => 'terracotta'])]),
                            TF::col('col_ldc_fr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '48', '16'), 'css_id' => 'catering-form']),
                    ],
                ],
            ]),

            array_merge(TF::meta('landing_kitchen_careers_partners', 'contact_landing', '#9bb896'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_lkp_hero', 'cols-1', [
                            TF::col('col_lkp_h', 100, [
                                TF::widget('w_lkp_hero', 'hero', [
                                    'layout' => 'split',
                                    'badge' => $isIt ? 'Team Cucina, Rider & Partner' : 'Kitchen Careers & Franchise',
                                    'title' => $isIt ? 'Cresci con noi: entra in squadra o apri un punto vendita.' : 'Grow with our kitchen: join the team or partner today.',
                                    'subtitle' => $isIt ? 'Cerchiamo cuochi, responsabili di sala e driver puntuali. Orari flessibili e formazione continua.' : 'Now hiring chefs, front-of-house leads, and local drivers with flexible shifts and paid training.',
                                    'primary_text' => $isIt ? 'Invia Candidatura' : 'Apply Now',
                                    'primary_url' => '#partner-form',
                                    'secondary_text' => '',
                                ], ['bg_color' => '#18211d', 'text_color' => '#edf1ed', 'accent_color' => '#9bb896', 'min_height' => '360', 'border_radius' => '20']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#111614'], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_lkp_perks', 'cols-3', [
                            TF::col('col_lkp_p1', 33.333, [TF::widget('w_lkp_ib1', 'icon_box', ['icon' => 'fa fa-clock', 'title' => $isIt ? 'Turni Flessibili' : 'Flexible Scheduling', 'description' => $isIt ? 'Organizzazione chiara e turni concordati ogni settimana.' : 'Clear weekly scheduling balancing work and life.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                            TF::col('col_lkp_p2', 33.333, [TF::widget('w_lkp_ib2', 'icon_box', ['icon' => 'fa fa-utensils', 'title' => $isIt ? 'Pasti & Bonus' : 'Meals & Performance Bonus', 'description' => $isIt ? 'Pasto staff gratuito in turno e premi mensili sul team.' : 'Complimentary staff meals plus monthly team bonuses.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                            TF::col('col_lkp_p3', 33.333, [TF::widget('w_lkp_ib3', 'icon_box', ['icon' => 'fa fa-chart-line', 'title' => $isIt ? 'Crescita Reale' : 'Rapid Growth Path', 'description' => $isIt ? 'Percorsi interni verso chef de partie e store manager.' : 'Clear advancement to kitchen lead or flagship store manager.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_lkp_form', 'center-focus', [
                            TF::col('col_lkp_fl', 20, []),
                            TF::col('col_lkp_fc', 60, [TF::widget('w_lkp_ct', 'ti_contact', ['wrapper_title' => $isIt ? 'Candidati o Diventa Partner' : 'Send Your Application'], ['theme_preset' => 'modern_light'])]),
                            TF::col('col_lkp_fr', 20, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('12', '16', '48', '16'), 'css_id' => 'partner-form']),
                    ],
                ],
            ]),

            array_merge(TF::meta('landing_chef_webgl_video', 'contact_landing', '#38bdf8'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_lcv_hero', 'cols-1', [
                            TF::col('col_lcv_h', 100, [
                                TF::widget('w_lcv_three', 'three_hero', [
                                    'preset' => 'aurora_mesh',
                                    'badge' => $isIt ? 'Dietro le Quinte • Cucina Aperta' : 'Behind The Pass • Live Kitchen',
                                    'title' => $isIt ? 'Dove nasce ogni *ricetta*' : 'Inside our *signature* kitchen',
                                    'subtitle' => $isIt ? 'Materie prime selezionate all\'alba, preparazioni espresse e tecnica contemporanea.' : 'Dawn-picked market produce, open-flame craft, and culinary precision in motion.',
                                    'primary_text' => $isIt ? 'Esplora il Menu' : 'Explore Menu',
                                    'primary_url' => '/local/menus',
                                    'secondary_text' => $isIt ? 'Prenota Ora' : 'Book Table',
                                    'secondary_url' => '/reservation',
                                ], ['bg_color' => '#0b1120', 'text_color' => '#f8fafc', 'accent_color' => '#38bdf8', 'glow_color' => '#818cf8', 'font_family' => 'Space Grotesk', 'min_height' => '440']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0b1120'], ['padding' => TF::pad('24', '16', '24', '16')]),
                        TF::section('sec_lcv_vid', 'center-focus', [
                            TF::col('col_lcv_vl', 15, []),
                            TF::col('col_lcv_vc', 70, [TF::widget('w_lcv_vd', 'video', ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'], ['aspect_ratio' => '16/9', 'border_radius' => '20'])]),
                            TF::col('col_lcv_vr', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0b1120'], ['padding' => TF::pad('12', '16', '28', '16')]),
                        TF::section('sec_lcv_ps', 'cols-1', [
                            TF::col('col_lcv_p', 100, [
                                TF::widget('w_lcv_px', 'parallax_showcase', [
                                    'layout' => 'right',
                                    'kicker' => $isIt ? 'Stagionalità & Metodo' : 'Seasonality & Craft',
                                    'title' => $isIt ? 'Preparato fresco, *mai congelato*' : 'Cooked to order, *never frozen*',
                                    'description' => $isIt ? 'Scegli dal nostro menu online per consegna o cena in sala.' : 'Order direct online or reserve your front-row dinner table.',
                                    'button_text' => $isIt ? 'Ordina Online' : 'Order Online',
                                    'button_url' => '/local/menus',
                                ], ['bg_color' => '#0f172a', 'text_color' => '#f8fafc', 'accent_color' => '#38bdf8', 'border_color' => '#1e293b', 'font_family' => 'Space Grotesk']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#0b1120'], ['padding' => TF::pad('12', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('contact_glovo_help_center', 'contact_landing', '#264234'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_cgh_top', 'cols-1', [
                            TF::col('col_cgh_h', 100, [
                                TF::widget('w_cgh_head', 'heading', ['kicker' => $isIt ? 'Centro Assistenza Diretta' : 'Direct Support Hub', 'text' => $isIt ? 'Come possiamo aiutarti con il tuo ordine?' : 'How can we help with your order?', 'tag' => 'h1'], ['align' => 'center', 'color' => '#f4f2ec', 'kicker_color' => '#dce2db', 'font_size' => '38', 'font_size_tablet' => '30', 'font_size_mobile' => '25']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#264234'], ['padding' => TF::pad('40', '16', '32', '16')]),
                        TF::section('sec_cgh_boxes', 'cols-3', [
                            TF::col('col_cgh_1', 33.333, [TF::widget('w_cgh_ib1', 'icon_box', ['icon' => 'fa fa-box-open', 'title' => $isIt ? 'Stato Consegna' : 'Order Tracking', 'description' => $isIt ? 'Chiamaci o scrivici per modifiche rapide prima della partenza del rider.' : 'Message or call us immediately for rapid order adjustments before dispatch.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                            TF::col('col_cgh_2', 33.333, [TF::widget('w_cgh_ib2', 'icon_box', ['icon' => 'fa fa-allergies', 'title' => $isIt ? 'Allergie & Intolleranze' : 'Allergens & Dietary', 'description' => $isIt ? 'La cucina verifica personalmente ogni nota allergeni prima di preparare.' : 'Our kitchen checks every dietary note carefully prior to cooking.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                            TF::col('col_cgh_3', 33.333, [TF::widget('w_cgh_ib3', 'icon_box', ['icon' => 'fa fa-file-invoice', 'title' => $isIt ? 'Fatture & Rimborsi' : 'Invoices & Refunds', 'description' => $isIt ? 'Supporto rapido su scontrini, fatture aziendali e segnalazioni.' : 'Fast assistance for receipts, business invoices, or order issues.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_cgh_body', 'cols-2', [
                            TF::col('col_cgh_fq', 48, [
                                TF::widget('w_cgh_acc', 'accordion', []),
                                TF::widget('w_cgh_inf', 'info_box', []),
                            ]),
                            TF::col('col_cgh_ct', 52, [
                                TF::widget('w_cgh_form', 'ti_contact', ['wrapper_title' => $isIt ? 'Invia una Segnalazione Rapida' : 'Send Support Ticket'], ['theme_preset' => 'botanical_sage']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('28', '16', '48', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
