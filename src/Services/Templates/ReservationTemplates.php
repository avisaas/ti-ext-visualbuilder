<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class ReservationTemplates
{
    public static function all(bool $isIt): array
    {
        return [
            array_merge(TF::meta('reservation_split', 'reservation', '#059669'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_rs_head', 'cols-1', [
                            TF::col('col_rs_h', 100, [
                                TF::widget('w_rs_hero', 'hero', [
                                    'layout' => 'centered',
                                    'badge' => $isIt ? 'Prenotazione Immediata' : 'Instant Table Booking',
                                    'title' => $isIt ? 'Riserva il tuo tavolo in pochi secondi' : 'Reserve your table in seconds',
                                    'subtitle' => $isIt ? 'Scegli data, numero di ospiti e fascia oraria per ricevere conferma istantanea.' : 'Select your date, party size, and time slot for instant confirmation.',
                                    'primary_text' => '',
                                    'secondary_text' => '',
                                ], ['bg_color' => '#064e3b', 'text_color' => '#ecfdf5', 'accent_color' => '#6ee7b7', 'min_height' => '230', 'border_radius' => '18']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_rs_body', 'sidebar-right', [
                            TF::col('col_rs_form', 65, [
                                TF::widget('w_rs_book', 'ti_booking', ['wrapper_title' => $isIt ? 'Dettagli della Prenotazione' : 'Reservation Details'], ['theme_preset' => 'modern_light', 'accent_color' => '#059669']),
                            ]),
                            TF::col('col_rs_side', 35, [
                                TF::widget('w_rs_info', 'info_box', ['title' => $isIt ? 'Orari Sala & Gruppi' : 'Dining Hours & Groups', 'items' => $isIt ? "Pranzo: 12:00 - 15:00\nCena: 19:00 - 23:30\nPer tavolate oltre 8 persone chiamaci direttamente." : "Lunch: 12:00 - 15:00\nDinner: 19:00 - 23:30\nFor parties over 8 guests, please call us directly."]),
                                TF::widget('w_rs_map', 'map', [], ['height' => '260']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('16', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('reservation_events', 'reservation', '#b45309'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_re_top', 'cols-1', [
                            TF::col('col_re_t', 100, [
                                TF::widget('w_re_h', 'heading', ['kicker' => $isIt ? 'Esperienza in Sala' : 'Dining Experience', 'text' => $isIt ? 'Scegli l\'atmosfera perfetta per la tua serata' : 'Choose the perfect setting for your evening', 'tag' => 'h1'], ['align' => 'center', 'font_size' => '38', 'font_size_tablet' => '30', 'font_size_mobile' => '26']),
                                TF::widget('w_re_p', 'text', ['html' => $isIt ? '<p>Dalla sala principale al tavolo chef o al dehors estivo: prenota online con conferma automatica.</p>' : '<p>From our main dining room to the outdoor terrace or private lounge: book online with instant confirmation.</p>'], ['align' => 'center']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#fffbeb'], ['padding' => TF::pad('40', '16', '28', '16')]),
                        TF::section('sec_re_rooms', 'cols-3', [
                            TF::col('col_re_1', 33.333, [TF::widget('w_re_ib1', 'icon_box', ['icon' => 'fa fa-wine-glass-alt', 'title' => $isIt ? 'Sala Principale' : 'Main Dining Room', 'description' => $isIt ? 'Atmosfera intima con luci calde e servizio al tavolo curato.' : 'Warm lighting, intimate seating, and attentive table service.'])]),
                            TF::col('col_re_2', 33.333, [TF::widget('w_re_ib2', 'icon_box', ['icon' => 'fa fa-sun', 'title' => $isIt ? 'Dehors / Terrazza' : 'Outdoor Patio', 'description' => $isIt ? 'Tavoli all\'aperto ideali per cene estive e aperitivi.' : 'Open-air tables ideal for sunset dinners and cocktails.'])]),
                            TF::col('col_re_3', 33.333, [TF::widget('w_re_ib3', 'icon_box', ['icon' => 'fa fa-users', 'title' => $isIt ? 'Sala Privata Eventi' : 'Private Events Room', 'description' => $isIt ? 'Spazio riservato fino a 24 ospiti per compleanni e cene aziendali.' : 'Private lounge for up to 24 guests for celebrations and corporate dinners.'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_re_book', 'center-focus', [
                            TF::col('col_re_bl', 15, []),
                            TF::col('col_re_bc', 70, [TF::widget('w_re_bk', 'ti_booking', ['wrapper_title' => $isIt ? 'Prenota il tuo Tavolo' : 'Book Your Table'])]),
                            TF::col('col_re_br', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('20', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('reservation_atelier_candlelight', 'reservation', '#e6c387'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_rac_hero', 'cols-1', [
                            TF::col('col_rac_h', 100, [
                                TF::widget('w_rac_three', 'three_hero', [
                                    'preset' => 'gold_embers',
                                    'badge' => $isIt ? 'Sala Degustazione • Solo su Prenotazione' : 'Evening Dining • Table Reservations',
                                    'title' => $isIt ? 'Una serata a *lume di candela*' : 'Reserve an evening *by candlelight*',
                                    'subtitle' => $isIt ? 'Bancone dello Chef dal vivo, cantina selezionata e tavoli intimi riservati.' : 'Front-row Chef Counter seats, curated wine pairings, and intimate evening tables.',
                                    'primary_text' => $isIt ? 'Scegli Tavolo' : 'Select Date',
                                    'primary_url' => '#booking-cal',
                                    'secondary_text' => '',
                                ], ['bg_color' => '#100b09', 'text_color' => '#fcf2e4', 'accent_color' => '#e6c387', 'font_family' => 'Cormorant Garamond', 'min_height' => '360']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('24', '16', '20', '16')]),
                        TF::section('sec_rac_cal', 'center-focus', [
                            TF::col('col_rac_cl', 15, []),
                            TF::col('col_rac_cc', 70, [
                                TF::widget('w_rac_bk', 'ti_booking', ['wrapper_title' => $isIt ? 'Conferma il tuo Tavolo' : 'Reserve Your Table'], ['theme_preset' => 'atelier_gold']),
                            ]),
                            TF::col('col_rac_cr', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#100b09'], ['padding' => TF::pad('12', '16', '48', '16'), 'css_id' => 'booking-cal']),
                    ],
                ],
            ]),

            array_merge(TF::meta('reservation_wolt_instant_table', 'reservation', '#18181b'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_rwi_steps', 'cols-3', [
                            TF::col('col_rwi_s1', 33.333, [TF::widget('w_rwi_h1', 'html', ['html' => TF::stepCardHtml('01', $isIt ? 'Numero Ospiti' : 'Party Size', $isIt ? 'Seleziona da 1 a 12 persone in un tocco.' : 'Pick anywhere from 1 to 12 diners in seconds.', '#ffffff', '#18181b', '#efece6', '#18181b')])]),
                            TF::col('col_rwi_s2', 33.333, [TF::widget('w_rwi_h2', 'html', ['html' => TF::stepCardHtml('02', $isIt ? 'Orario in Tempo Reale' : 'Live Time Slots', $isIt ? 'Disponibilità reale sincronizzata con la sala.' : 'Real-time floor availability updated live.', '#ffffff', '#18181b', '#efece6', '#18181b')])]),
                            TF::col('col_rwi_s3', 33.333, [TF::widget('w_rwi_h3', 'html', ['html' => TF::stepCardHtml('03', $isIt ? 'Conferma Istantanea' : 'Instant Email SMS', $isIt ? 'Ricevi subito la conferma e le indicazioni.' : 'Instant confirmation + directions on your phone.', '#ffffff', '#18181b', '#efece6', '#18181b')])]),
                        ], ['container' => 'boxed', 'gap' => '18px'], ['background_type' => 'color', 'background_color' => '#f7f5f0'], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_rwi_main', 'sidebar-right', [
                            TF::col('col_rwi_b', 62, [TF::widget('w_rwi_bk', 'ti_booking', ['wrapper_title' => $isIt ? 'Prenota Subito' : 'Instant Reservation'], ['theme_preset' => 'modern_light'])]),
                            TF::col('col_rwi_m', 38, [
                                TF::widget('w_rwi_inf', 'info_box', []),
                                TF::widget('w_rwi_map', 'map', [], ['height' => '260']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '24px'], [], ['padding' => TF::pad('24', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('reservation_rooftop_parallax', 'reservation', '#d19a66'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_rrp_ps', 'cols-1', [
                            TF::col('col_rrp_p', 100, [
                                TF::widget('w_rrp_px', 'parallax_showcase', [
                                    'layout' => 'depth',
                                    'kicker' => $isIt ? 'Tramonto • Lounge & Terrazza' : 'Sunset Deck • Cocktails & Grill',
                                    'title' => $isIt ? 'Aperitivi & cene *sotto le stelle*' : 'Rooftop evenings *under the sky*',
                                    'description' => $isIt ? 'Prenota il tuo tavolo panoramico al tramonto per aperitivo signature o cena completa.' : 'Book a sunset lounge table for signature cocktails and wood-fired sharing plates.',
                                    'button_text' => $isIt ? 'Riserva Ora' : 'Reserve Sunset Table',
                                    'button_url' => '#rooftop-form',
                                ], ['bg_color' => '#14110f', 'text_color' => '#f5efe6', 'accent_color' => '#d19a66', 'border_color' => '#2e251e', 'font_family' => 'Playfair Display', 'parallax_strength' => '50']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#14110f'], ['padding' => TF::pad('28', '16', '24', '16')]),
                        TF::section('sec_rrp_book', 'center-focus', [
                            TF::col('col_rrp_bl', 15, []),
                            TF::col('col_rrp_bc', 70, [TF::widget('w_rrp_bk', 'ti_booking', ['wrapper_title' => $isIt ? 'Prenota Terrazza / Sala' : 'Book Terrace or Dining Room'], ['theme_preset' => 'terracotta'])]),
                            TF::col('col_rrp_br', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('28', '16', '32', '16'), 'css_id' => 'rooftop-form']),
                        TF::section('sec_rrp_rev', 'cols-1', [
                            TF::col('col_rrp_rv', 100, [TF::widget('w_rrp_ti', 'ti_reviews', ['wrapper_title' => $isIt ? 'Chi è già stato da noi' : 'Guest Reviews'], ['theme_preset' => 'modern_light'])]),
                        ], ['container' => 'boxed', 'gap' => '16px'], ['background_type' => 'color', 'background_color' => '#faf6f0'], ['padding' => TF::pad('24', '16', '48', '16')]),
                    ],
                ],
            ]),

            array_merge(TF::meta('reservation_group_vip_brunch', 'reservation', '#264234'), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_rgv_top', 'cols-1', [
                            TF::col('col_rgv_h', 100, [
                                TF::widget('w_rgv_head', 'heading', ['kicker' => $isIt ? 'Weekend Brunch & Feste' : 'Weekend Brunch & Celebrations', 'text' => $isIt ? 'Tavolate, Compleanni ed Eventi Privati' : 'Group Dining, Birthdays & VIP Tables', 'tag' => 'h1'], ['align' => 'center', 'color' => '#1b2b23', 'kicker_color' => '#264234', 'font_family' => 'Fraunces', 'font_size' => '42', 'font_size_tablet' => '34', 'font_size_mobile' => '28']),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '12px'], ['background_type' => 'color', 'background_color' => '#f4f2ec'], ['padding' => TF::pad('36', '16', '20', '16')]),
                        TF::section('sec_rgv_tiers', 'cols-3', [
                            TF::col('col_rgv_1', 33.333, [TF::widget('w_rgv_ib1', 'icon_box', ['icon' => 'fa fa-champagne-glasses', 'title' => $isIt ? 'Tavoli 6–12 Ospiti' : 'Tables for 6–12 Guests', 'description' => $isIt ? 'Area dedicata con menu alla carta o formula brunch condiviso.' : 'Reserved long tables with a la carte or shared brunch feasts.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                            TF::col('col_rgv_2', 33.333, [TF::widget('w_rgv_ib2', 'icon_box', ['icon' => 'fa fa-gift', 'title' => $isIt ? 'Saletta Privata (24 pax)' : 'Private Room (Up to 24)', 'description' => $isIt ? 'Allestimento personalizzato, torta e selezione vini dedicata.' : 'Custom table setup, celebratory cake options, and dedicated host.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                            TF::col('col_rgv_3', 33.333, [TF::widget('w_rgv_ib3', 'icon_box', ['icon' => 'fa fa-building', 'title' => $isIt ? 'Esclusiva Locale Intero' : 'Full Venue Buyout', 'description' => $isIt ? 'Per cene aziendali, lanci brand ed eventi privati fino a 80 posti.' : 'Complete restaurant exclusivity for corporate dinners up to 80 guests.'], ['icon_color' => '#264234', 'icon_bg' => '#dce2db'])]),
                        ], ['container' => 'boxed', 'gap' => '20px'], [], ['padding' => TF::pad('28', '16', '20', '16')]),
                        TF::section('sec_rgv_bk', 'center-focus', [
                            TF::col('col_rgv_bl', 15, []),
                            TF::col('col_rgv_bc', 70, [TF::widget('w_rgv_bk', 'ti_booking', ['wrapper_title' => $isIt ? 'Richiedi & Prenota Data' : 'Select Date & Party Size'], ['theme_preset' => 'botanical_sage'])]),
                            TF::col('col_rgv_br', 15, []),
                        ], ['container' => 'boxed', 'gap' => '16px'], [], ['padding' => TF::pad('16', '16', '48', '16')]),
                    ],
                ],
            ]),
        ];
    }
}
