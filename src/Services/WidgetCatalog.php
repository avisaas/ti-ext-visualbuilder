<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

class WidgetCatalog
{
    public static function sectionLayouts(): array
    {
        return [
            'cols-1' => ['label' => LangHelper::t('layouts.cols-1'), 'widths' => [100]],
            'cols-2' => ['label' => LangHelper::t('layouts.cols-2'), 'widths' => [50, 50]],
            'cols-3' => ['label' => LangHelper::t('layouts.cols-3'), 'widths' => [33.333, 33.333, 33.333]],
            'cols-4' => ['label' => LangHelper::t('layouts.cols-4'), 'widths' => [25, 25, 25, 25]],
            'sidebar-left' => ['label' => LangHelper::t('layouts.sidebar-left'), 'widths' => [33.333, 66.667]],
            'sidebar-right' => ['label' => LangHelper::t('layouts.sidebar-right'), 'widths' => [66.667, 33.333]],
            'narrow-left' => ['label' => LangHelper::t('layouts.narrow-left'), 'widths' => [25, 75]],
            'narrow-right' => ['label' => LangHelper::t('layouts.narrow-right'), 'widths' => [75, 25]],
            'center-focus' => ['label' => LangHelper::t('layouts.center-focus'), 'widths' => [20, 60, 20]],
        ];
    }

    public static function defaultGlobalStyles(): array
    {
        return [
            'colors' => [
                'primary' => '#ff4900',
                'secondary' => '#1e293b',
                'accent' => '#f59e0b',
                'background' => '#ffffff',
                'surface' => '#f8fafc',
                'text' => '#0f172a',
                'muted' => '#64748b',
                'border' => '#e2e8f0',
            ],
            'typography' => [
                'heading_font' => 'Inter',
                'body_font' => 'Inter',
                'base_size' => '16',
                'heading_weight' => '700',
                'line_height' => '1.6',
            ],
            'layout' => [
                'container_width' => '1200',
                'border_radius' => '12',
                'button_radius' => '8',
                'button_padding_y' => '12',
                'button_padding_x' => '24',
            ],
            'custom_css' => '',
        ];
    }

    public static function googleFonts(): array
    {
        return [
            'System Default' => 'system-ui, -apple-system, sans-serif',
            'Inter' => "'Inter', sans-serif",
            'Plus Jakarta Sans' => "'Plus Jakarta Sans', sans-serif",
            'Poppins' => "'Poppins', sans-serif",
            'Montserrat' => "'Montserrat', sans-serif",
            'DM Sans' => "'DM Sans', sans-serif",
            'Outfit' => "'Outfit', sans-serif",
            'Playfair Display' => "'Playfair Display', serif",
            'Cormorant Garamond' => "'Cormorant Garamond', serif",
            'DM Serif Display' => "'DM Serif Display', serif",
            'Fraunces' => "'Fraunces', serif",
            'Merriweather' => "'Merriweather', serif",
            'Lora' => "'Lora', serif",
            'Space Grotesk' => "'Space Grotesk', sans-serif",
            'Syne' => "'Syne', sans-serif",
        ];
    }

    public static function widgets(): array
    {
        $t = fn (string $k): string => LangHelper::t($k);

        return [
            'heading' => [
                'type' => 'heading',
                'name' => $t('widgets.heading'),
                'category' => 'basic',
                'icon' => 'fa fa-heading',
                'inline_editable' => ['selector' => '.vb-heading-text', 'field' => 'text'],
                'defaults' => [
                    'content' => [
                        'kicker' => '',
                        'text' => $t('defaults.heading_title'),
                        'tag' => 'h2',
                        'link' => '',
                    ],
                    'style' => [
                        'align' => 'left',
                        'color' => '',
                        'kicker_color' => '',
                        'font_family' => '',
                        'font_size' => '36',
                        'font_size_tablet' => '30',
                        'font_size_mobile' => '26',
                        'font_weight' => '700',
                        'line_height' => '1.2',
                        'letter_spacing' => '-0.02em',
                    ],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'kicker', 'label' => $t('fields.kicker'), 'type' => 'text'],
                        ['key' => 'text', 'label' => $t('fields.heading_text'), 'type' => 'textarea'],
                        ['key' => 'tag', 'label' => $t('fields.html_tag'), 'type' => 'select', 'options' => ['h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6']],
                        ['key' => 'link', 'label' => $t('fields.link_optional'), 'type' => 'text', 'placeholder' => 'https://...'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'kicker_color', 'label' => $t('fields.kicker_color'), 'type' => 'color'],
                        ['key' => 'font_family', 'label' => $t('fields.font'), 'type' => 'font'],
                        ['key' => 'font_size', 'label' => $t('fields.size_px'), 'type' => 'responsive_number', 'min' => 12, 'max' => 110],
                        ['key' => 'font_weight', 'label' => $t('fields.weight'), 'type' => 'select', 'options' => ['400' => $t('fields.opt_regular'), '500' => $t('fields.opt_medium'), '600' => $t('fields.opt_semibold'), '700' => $t('fields.opt_bold'), '800' => $t('fields.opt_extrabold')]],
                        ['key' => 'line_height', 'label' => $t('fields.line_height'), 'type' => 'text', 'placeholder' => '1.2'],
                        ['key' => 'letter_spacing', 'label' => $t('fields.letter_spacing'), 'type' => 'text', 'placeholder' => '-0.02em'],
                    ],
                ],
            ],

            'text' => [
                'type' => 'text',
                'name' => $t('widgets.text'),
                'category' => 'basic',
                'icon' => 'fa fa-align-left',
                'inline_editable' => ['selector' => '.vb-rich-text', 'field' => 'html', 'rich' => true],
                'defaults' => [
                    'content' => ['html' => $t('defaults.text_html')],
                    'style' => [
                        'align' => 'left',
                        'color' => '',
                        'font_family' => '',
                        'font_size' => '16',
                        'font_size_tablet' => '16',
                        'font_size_mobile' => '15',
                        'line_height' => '1.65',
                    ],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'html', 'label' => $t('fields.rich_html'), 'type' => 'richtext'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'font_family', 'label' => $t('fields.font'), 'type' => 'font'],
                        ['key' => 'font_size', 'label' => $t('fields.size_px'), 'type' => 'responsive_number', 'min' => 11, 'max' => 42],
                        ['key' => 'line_height', 'label' => $t('fields.line_height'), 'type' => 'text', 'placeholder' => '1.65'],
                    ],
                ],
            ],

            'button' => [
                'type' => 'button',
                'name' => $t('widgets.button'),
                'category' => 'basic',
                'icon' => 'fa fa-hand-pointer',
                'inline_editable' => ['selector' => '.vb-btn-label', 'field' => 'text'],
                'defaults' => [
                    'content' => [
                        'text' => $t('defaults.btn_text'),
                        'url' => '/local/menus',
                        'new_tab' => false,
                        'icon' => 'fa fa-arrow-right',
                        'full_width' => false,
                    ],
                    'style' => [
                        'align' => 'left',
                        'bg_color' => '',
                        'text_color' => '#ffffff',
                        'hover_bg_color' => '',
                        'border_color' => '',
                        'border_width' => '0',
                        'border_radius' => '8',
                        'font_size' => '15',
                        'font_weight' => '600',
                        'padding_y' => '12',
                        'padding_x' => '26',
                    ],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'text', 'label' => $t('fields.button_text'), 'type' => 'text'],
                        ['key' => 'url', 'label' => $t('fields.dest_url'), 'type' => 'text'],
                        ['key' => 'new_tab', 'label' => $t('fields.new_tab'), 'type' => 'toggle'],
                        ['key' => 'icon', 'label' => $t('fields.fa_icon'), 'type' => 'text'],
                        ['key' => 'full_width', 'label' => $t('fields.full_width'), 'type' => 'toggle'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'bg_color', 'label' => $t('fields.bg_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'hover_bg_color', 'label' => $t('fields.hover_bg_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'border_width', 'label' => $t('fields.border_width'), 'type' => 'number', 'min' => 0, 'max' => 10],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 999],
                        ['key' => 'font_size', 'label' => $t('fields.size_px'), 'type' => 'number', 'min' => 11, 'max' => 32],
                        ['key' => 'padding_y', 'label' => $t('fields.pad_y'), 'type' => 'number', 'min' => 4, 'max' => 40],
                        ['key' => 'padding_x', 'label' => $t('fields.pad_x'), 'type' => 'number', 'min' => 8, 'max' => 80],
                    ],
                ],
            ],

            'image' => [
                'type' => 'image',
                'name' => $t('widgets.image'),
                'category' => 'basic',
                'icon' => 'fa fa-image',
                'defaults' => [
                    'content' => ['src' => '', 'alt' => $t('defaults.img_alt'), 'caption' => '', 'link' => ''],
                    'style' => ['align' => 'center', 'width' => '100%', 'height' => 'auto', 'object_fit' => 'cover', 'border_radius' => '12', 'shadow' => 'md'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'src', 'label' => $t('fields.image'), 'type' => 'media'],
                        ['key' => 'alt', 'label' => $t('fields.alt_text'), 'type' => 'text'],
                        ['key' => 'caption', 'label' => $t('fields.caption'), 'type' => 'text'],
                        ['key' => 'link', 'label' => $t('fields.img_link'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'width', 'label' => $t('fields.width'), 'type' => 'text'],
                        ['key' => 'height', 'label' => $t('fields.height'), 'type' => 'text'],
                        ['key' => 'object_fit', 'label' => $t('fields.object_fit'), 'type' => 'select', 'options' => ['cover' => 'Cover', 'contain' => 'Contain', 'fill' => 'Fill']],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 200],
                        ['key' => 'shadow', 'label' => $t('fields.shadow'), 'type' => 'shadow'],
                    ],
                ],
            ],

            'icon_box' => [
                'type' => 'icon_box',
                'name' => $t('widgets.icon_box'),
                'category' => 'basic',
                'icon' => 'fa fa-star',
                'defaults' => [
                    'content' => [
                        'icon' => 'fa fa-utensils',
                        'title' => $t('defaults.icon_title'),
                        'description' => $t('defaults.icon_desc'),
                        'link' => '',
                    ],
                    'style' => ['align' => 'left', 'bg_color' => '#ffffff', 'icon_color' => '', 'icon_bg' => '', 'title_color' => '', 'text_color' => '', 'border_color' => '#e2e8f0', 'border_radius' => '14', 'shadow' => 'sm'],
                    'advanced' => array_merge(self::defaultAdvanced(), ['padding' => ['top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'unit' => 'px']]),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'icon', 'label' => $t('fields.fa_icon'), 'type' => 'text'],
                        ['key' => 'title', 'label' => $t('fields.title'), 'type' => 'text'],
                        ['key' => 'description', 'label' => $t('fields.description'), 'type' => 'textarea'],
                        ['key' => 'link', 'label' => $t('fields.link_optional'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'bg_color', 'label' => $t('fields.card_bg'), 'type' => 'color'],
                        ['key' => 'icon_color', 'label' => $t('fields.icon_color'), 'type' => 'color'],
                        ['key' => 'icon_bg', 'label' => $t('fields.icon_bg'), 'type' => 'color'],
                        ['key' => 'title_color', 'label' => $t('fields.title_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 60],
                        ['key' => 'shadow', 'label' => $t('fields.shadow'), 'type' => 'shadow'],
                    ],
                ],
            ],

            'spacer' => [
                'type' => 'spacer',
                'name' => $t('widgets.spacer'),
                'category' => 'basic',
                'icon' => 'fa fa-arrows-alt-v',
                'defaults' => [
                    'content' => [],
                    'style' => ['height' => '40', 'height_tablet' => '32', 'height_mobile' => '24'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [],
                    'style' => [['key' => 'height', 'label' => $t('fields.height_px'), 'type' => 'responsive_number', 'min' => 4, 'max' => 300]],
                ],
            ],

            'divider' => [
                'type' => 'divider',
                'name' => $t('widgets.divider'),
                'category' => 'basic',
                'icon' => 'fa fa-minus',
                'defaults' => [
                    'content' => [],
                    'style' => ['line_style' => 'solid', 'thickness' => '1', 'width' => '100%', 'color' => '#e2e8f0', 'align' => 'center'],
                    'advanced' => array_merge(self::defaultAdvanced(), ['padding' => ['top' => '12', 'right' => '0', 'bottom' => '12', 'left' => '0', 'unit' => 'px']]),
                ],
                'fields' => [
                    'content' => [],
                    'style' => [
                        ['key' => 'line_style', 'label' => $t('fields.line_style'), 'type' => 'select', 'options' => ['solid' => $t('fields.line_solid'), 'dashed' => $t('fields.line_dashed'), 'dotted' => $t('fields.line_dotted')]],
                        ['key' => 'thickness', 'label' => $t('fields.thickness'), 'type' => 'number', 'min' => 1, 'max' => 12],
                        ['key' => 'width', 'label' => $t('fields.width'), 'type' => 'text'],
                        ['key' => 'color', 'label' => $t('fields.line_color'), 'type' => 'color'],
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                    ],
                ],
            ],

            'video' => [
                'type' => 'video',
                'name' => $t('widgets.video'),
                'category' => 'basic',
                'icon' => 'fa fa-play-circle',
                'defaults' => [
                    'content' => ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'autoplay' => false, 'muted' => false],
                    'style' => ['aspect_ratio' => '16/9', 'border_radius' => '12'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'url', 'label' => $t('fields.video_url'), 'type' => 'text'],
                        ['key' => 'autoplay', 'label' => $t('fields.autoplay'), 'type' => 'toggle'],
                        ['key' => 'muted', 'label' => $t('fields.muted'), 'type' => 'toggle'],
                    ],
                    'style' => [
                        ['key' => 'aspect_ratio', 'label' => $t('fields.aspect_ratio'), 'type' => 'select', 'options' => ['16/9' => '16:9', '4/3' => '4:3', '1/1' => '1:1', '9/16' => '9:16']],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 60],
                    ],
                ],
            ],

            'html' => [
                'type' => 'html',
                'name' => $t('widgets.html'),
                'category' => 'basic',
                'icon' => 'fa fa-code',
                'defaults' => [
                    'content' => ['html' => '<div style="padding:16px;border-radius:10px;background:#f8fafc;border:1px dashed #cbd5e1;">'.e($t('defaults.html_placeholder')).'</div>'],
                    'style' => [],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [['key' => 'html', 'label' => $t('fields.safe_html'), 'type' => 'code']],
                    'style' => [],
                ],
            ],

            'hero' => [
                'type' => 'hero',
                'name' => $t('widgets.hero'),
                'category' => 'restaurant',
                'icon' => 'fa fa-window-maximize',
                'defaults' => [
                    'content' => [
                        'badge' => $t('defaults.hero_badge'),
                        'title' => $t('defaults.hero_title'),
                        'subtitle' => $t('defaults.hero_subtitle'),
                        'primary_text' => $t('defaults.hero_primary'),
                        'primary_url' => '/local/menus',
                        'secondary_text' => $t('defaults.hero_secondary'),
                        'secondary_url' => '/reservation',
                        'image' => '',
                        'layout' => 'split',
                    ],
                    'style' => ['bg_color' => '#111827', 'text_color' => '#ffffff', 'accent_color' => '', 'badge_bg' => 'rgba(255,255,255,0.12)', 'border_radius' => '18', 'min_height' => '420'],
                    'advanced' => array_merge(self::defaultAdvanced(), ['padding' => ['top' => '40', 'right' => '32', 'bottom' => '40', 'left' => '32', 'unit' => 'px']]),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'layout', 'label' => $t('fields.hero_layout'), 'type' => 'select', 'options' => ['split' => $t('fields.hero_split'), 'centered' => $t('fields.hero_centered')]],
                        ['key' => 'badge', 'label' => $t('fields.badge_top'), 'type' => 'text'],
                        ['key' => 'title', 'label' => $t('fields.hero_title'), 'type' => 'textarea'],
                        ['key' => 'subtitle', 'label' => $t('fields.subtitle'), 'type' => 'textarea'],
                        ['key' => 'primary_text', 'label' => $t('fields.primary_btn'), 'type' => 'text'],
                        ['key' => 'primary_url', 'label' => $t('fields.primary_url'), 'type' => 'text'],
                        ['key' => 'secondary_text', 'label' => $t('fields.secondary_btn'), 'type' => 'text'],
                        ['key' => 'secondary_url', 'label' => $t('fields.secondary_url'), 'type' => 'text'],
                        ['key' => 'image', 'label' => $t('fields.hero_img'), 'type' => 'media'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.bg_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'accent_color', 'label' => $t('fields.accent_cta'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 60],
                        ['key' => 'min_height', 'label' => $t('fields.min_height'), 'type' => 'number', 'min' => 200, 'max' => 900],
                    ],
                ],
            ],

            'dish_card' => [
                'type' => 'dish_card',
                'name' => $t('widgets.dish_card'),
                'category' => 'restaurant',
                'icon' => 'fa fa-hamburger',
                'defaults' => [
                    'content' => [
                        'image' => '',
                        'badge' => $t('defaults.dish_badge'),
                        'title' => $t('defaults.dish_title'),
                        'price' => $t('defaults.dish_price'),
                        'description' => $t('defaults.dish_desc'),
                        'button_text' => $t('defaults.dish_btn'),
                        'button_url' => '/local/menus',
                    ],
                    'style' => ['bg_color' => '#ffffff', 'text_color' => '', 'badge_color' => '', 'border_color' => '#e2e8f0', 'border_radius' => '16', 'shadow' => 'md'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'image', 'label' => $t('fields.dish_photo'), 'type' => 'media'],
                        ['key' => 'badge', 'label' => $t('fields.badge_lbl'), 'type' => 'text'],
                        ['key' => 'title', 'label' => $t('fields.dish_name'), 'type' => 'text'],
                        ['key' => 'price', 'label' => $t('fields.price'), 'type' => 'text'],
                        ['key' => 'description', 'label' => $t('fields.description'), 'type' => 'textarea'],
                        ['key' => 'button_text', 'label' => $t('fields.button_text'), 'type' => 'text'],
                        ['key' => 'button_url', 'label' => $t('fields.dest_url'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.card_bg'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'badge_color', 'label' => $t('fields.badge_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                        ['key' => 'shadow', 'label' => $t('fields.shadow'), 'type' => 'shadow'],
                    ],
                ],
            ],

            'promo_banner' => [
                'type' => 'promo_banner',
                'name' => $t('widgets.promo_banner'),
                'category' => 'restaurant',
                'icon' => 'fa fa-tag',
                'defaults' => [
                    'content' => [
                        'title' => $t('defaults.promo_title'),
                        'subtitle' => $t('defaults.promo_sub'),
                        'coupon_code' => 'WELCOME15',
                        'button_text' => $t('defaults.promo_btn'),
                        'button_url' => '/local/menus',
                    ],
                    'style' => ['bg_color' => '', 'text_color' => '#ffffff', 'border_radius' => '14'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'title', 'label' => $t('fields.offer_title'), 'type' => 'text'],
                        ['key' => 'subtitle', 'label' => $t('fields.details'), 'type' => 'text'],
                        ['key' => 'coupon_code', 'label' => $t('fields.coupon_code'), 'type' => 'text'],
                        ['key' => 'button_text', 'label' => $t('fields.button_text'), 'type' => 'text'],
                        ['key' => 'button_url', 'label' => $t('fields.dest_url'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.banner_bg'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                    ],
                ],
            ],

            'three_hero' => [
                'type' => 'three_hero',
                'name' => $t('widgets.three_hero'),
                'category' => 'restaurant',
                'icon' => 'fa fa-cubes',
                'inline_editable' => ['selector' => '.vb-three-title', 'field' => 'title'],
                'defaults' => [
                    'content' => [
                        'preset' => 'gold_embers',
                        'badge' => $t('defaults.three_badge'),
                        'title' => $t('defaults.three_title'),
                        'subtitle' => $t('defaults.three_sub'),
                        'primary_text' => $t('defaults.hero_primary'),
                        'primary_url' => '/local/menus',
                        'secondary_text' => $t('defaults.hero_secondary'),
                        'secondary_url' => '/reservation',
                        'bg_image' => '',
                    ],
                    'style' => [
                        'bg_color' => '#100b09',
                        'text_color' => '#fcf2e4',
                        'accent_color' => '#e6c387',
                        'glow_color' => '#cfa96c',
                        'overlay_opacity' => '0.58',
                        'particle_count' => '140',
                        'font_family' => 'Cormorant Garamond',
                        'min_height' => '540',
                        'border_radius' => '20',
                    ],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'preset', 'label' => $t('fields.scene_preset'), 'type' => 'select', 'options' => [
                            'gold_embers' => $t('fields.preset_embers'),
                            'silk_waves' => $t('fields.preset_waves'),
                            'aurora_mesh' => $t('fields.preset_aurora'),
                        ]],
                        ['key' => 'badge', 'label' => $t('fields.badge_top'), 'type' => 'text'],
                        ['key' => 'title', 'label' => $t('fields.hero_title'), 'type' => 'textarea', 'placeholder' => $t('fields.accent_hint')],
                        ['key' => 'subtitle', 'label' => $t('fields.subtitle'), 'type' => 'textarea'],
                        ['key' => 'primary_text', 'label' => $t('fields.primary_btn'), 'type' => 'text'],
                        ['key' => 'primary_url', 'label' => $t('fields.primary_url'), 'type' => 'text'],
                        ['key' => 'secondary_text', 'label' => $t('fields.secondary_btn'), 'type' => 'text'],
                        ['key' => 'secondary_url', 'label' => $t('fields.secondary_url'), 'type' => 'text'],
                        ['key' => 'bg_image', 'label' => $t('fields.hero_img'), 'type' => 'media'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.bg_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'accent_color', 'label' => $t('fields.accent_cta'), 'type' => 'color'],
                        ['key' => 'glow_color', 'label' => $t('fields.kicker_color'), 'type' => 'color'],
                        ['key' => 'overlay_opacity', 'label' => $t('fields.overlay_opacity'), 'type' => 'text', 'placeholder' => '0.58'],
                        ['key' => 'particle_count', 'label' => $t('fields.particle_count'), 'type' => 'number', 'min' => 40, 'max' => 300],
                        ['key' => 'font_family', 'label' => $t('fields.font'), 'type' => 'font'],
                        ['key' => 'min_height', 'label' => $t('fields.min_height'), 'type' => 'number', 'min' => 260, 'max' => 920],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                    ],
                ],
            ],

            'parallax_showcase' => [
                'type' => 'parallax_showcase',
                'name' => $t('widgets.parallax_showcase'),
                'category' => 'restaurant',
                'icon' => 'fa fa-layer-group',
                'defaults' => [
                    'content' => [
                        'layout' => 'left',
                        'kicker' => $t('defaults.parallax_kicker'),
                        'title' => $t('defaults.parallax_title'),
                        'description' => $t('defaults.parallax_desc'),
                        'button_text' => $t('defaults.parallax_btn'),
                        'button_url' => '/reservation',
                        'image' => '',
                    ],
                    'style' => [
                        'bg_color' => '#190d0e',
                        'text_color' => '#fcf2e4',
                        'accent_color' => '#e6c387',
                        'border_color' => '#cfa96c58',
                        'font_family' => 'Cormorant Garamond',
                        'parallax_strength' => '45',
                        'tilt_hover' => true,
                        'reveal_scroll' => true,
                        'border_radius' => '18',
                    ],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'layout', 'label' => $t('fields.showcase_layout'), 'type' => 'select', 'options' => [
                            'left' => $t('fields.showcase_left'),
                            'right' => $t('fields.showcase_right'),
                            'depth' => $t('fields.showcase_depth'),
                        ]],
                        ['key' => 'kicker', 'label' => $t('fields.kicker'), 'type' => 'text'],
                        ['key' => 'title', 'label' => $t('fields.title'), 'type' => 'textarea', 'placeholder' => $t('fields.accent_hint')],
                        ['key' => 'description', 'label' => $t('fields.description'), 'type' => 'textarea'],
                        ['key' => 'button_text', 'label' => $t('fields.button_text'), 'type' => 'text'],
                        ['key' => 'button_url', 'label' => $t('fields.dest_url'), 'type' => 'text'],
                        ['key' => 'image', 'label' => $t('fields.image'), 'type' => 'media'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.bg_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'accent_color', 'label' => $t('fields.accent_cta'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'font_family', 'label' => $t('fields.font'), 'type' => 'font'],
                        ['key' => 'parallax_strength', 'label' => $t('fields.parallax_strength'), 'type' => 'number', 'min' => 0, 'max' => 120],
                        ['key' => 'tilt_hover', 'label' => $t('fields.tilt_hover'), 'type' => 'toggle'],
                        ['key' => 'reveal_scroll', 'label' => $t('fields.reveal_scroll'), 'type' => 'toggle'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                    ],
                ],
            ],

            'marquee_bar' => [
                'type' => 'marquee_bar',
                'name' => $t('widgets.marquee_bar'),
                'category' => 'restaurant',
                'icon' => 'fa fa-stream',
                'defaults' => [
                    'content' => [
                        'items' => $t('defaults.marquee_lines'),
                        'separator' => '✦',
                    ],
                    'style' => [
                        'bg_color' => '#140d0a',
                        'text_color' => '#e6c387',
                        'border_color' => '#cfa96c58',
                        'speed' => '26',
                        'font_size' => '13',
                    ],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'items', 'label' => $t('fields.marquee_items'), 'type' => 'textarea'],
                        ['key' => 'separator', 'label' => $t('fields.marquee_sep'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.bg_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'speed', 'label' => $t('fields.marquee_speed'), 'type' => 'number', 'min' => 8, 'max' => 80],
                        ['key' => 'font_size', 'label' => $t('fields.size_px'), 'type' => 'number', 'min' => 11, 'max' => 28],
                    ],
                ],
            ],

            'testimonial' => [
                'type' => 'testimonial',
                'name' => $t('widgets.testimonial'),
                'category' => 'restaurant',
                'icon' => 'fa fa-quote-left',
                'defaults' => [
                    'content' => [
                        'quote' => $t('defaults.quote_text'),
                        'author' => $t('defaults.quote_author'),
                        'role' => $t('defaults.quote_role'),
                        'stars' => '5',
                    ],
                    'style' => ['bg_color' => '#ffffff', 'text_color' => '', 'star_color' => '#f59e0b', 'border_color' => '#e2e8f0', 'border_radius' => '14', 'shadow' => 'sm'],
                    'advanced' => array_merge(self::defaultAdvanced(), ['padding' => ['top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'unit' => 'px']]),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'quote', 'label' => $t('fields.quote'), 'type' => 'textarea'],
                        ['key' => 'author', 'label' => $t('fields.author'), 'type' => 'text'],
                        ['key' => 'role', 'label' => $t('fields.role'), 'type' => 'text'],
                        ['key' => 'stars', 'label' => $t('fields.stars'), 'type' => 'select', 'options' => ['5' => $t('fields.stars_5'), '4' => $t('fields.stars_4'), '3' => $t('fields.stars_3')]],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.card_bg'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'star_color', 'label' => $t('fields.star_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                        ['key' => 'shadow', 'label' => $t('fields.shadow'), 'type' => 'shadow'],
                    ],
                ],
            ],

            'info_box' => [
                'type' => 'info_box',
                'name' => $t('widgets.info_box'),
                'category' => 'restaurant',
                'icon' => 'fa fa-clock',
                'defaults' => [
                    'content' => [
                        'title' => $t('defaults.info_title'),
                        'items' => $t('defaults.info_hours'),
                        'address' => $t('defaults.info_address'),
                        'phone' => $t('defaults.info_phone'),
                        'email' => $t('defaults.info_email'),
                    ],
                    'style' => ['bg_color' => '#ffffff', 'text_color' => '', 'border_color' => '#e2e8f0', 'border_radius' => '14'],
                    'advanced' => array_merge(self::defaultAdvanced(), ['padding' => ['top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'unit' => 'px']]),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'title', 'label' => $t('fields.title'), 'type' => 'text'],
                        ['key' => 'items', 'label' => $t('fields.hours_lines'), 'type' => 'textarea'],
                        ['key' => 'address', 'label' => $t('fields.address'), 'type' => 'text'],
                        ['key' => 'phone', 'label' => $t('fields.phone'), 'type' => 'text'],
                        ['key' => 'email', 'label' => $t('fields.email'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.bg_color'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                    ],
                ],
            ],

            'accordion' => [
                'type' => 'accordion',
                'name' => $t('widgets.accordion'),
                'category' => 'restaurant',
                'icon' => 'fa fa-list-ul',
                'defaults' => [
                    'content' => ['items' => $t('defaults.faq_items')],
                    'style' => ['bg_color' => '#ffffff', 'text_color' => '', 'border_color' => '#e2e8f0', 'border_radius' => '12'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [['key' => 'items', 'label' => $t('fields.faq_lines'), 'type' => 'textarea']],
                    'style' => [
                        ['key' => 'bg_color', 'label' => $t('fields.item_bg'), 'type' => 'color'],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 32],
                    ],
                ],
            ],

            'map' => [
                'type' => 'map',
                'name' => $t('widgets.map'),
                'category' => 'restaurant',
                'icon' => 'fa fa-map-marker-alt',
                'defaults' => [
                    'content' => ['query' => $t('defaults.map_query'), 'zoom' => '15'],
                    'style' => ['height' => '340', 'border_radius' => '14'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'query', 'label' => $t('fields.map_query'), 'type' => 'text'],
                        ['key' => 'zoom', 'label' => $t('fields.zoom'), 'type' => 'number', 'min' => 5, 'max' => 20],
                    ],
                    'style' => [
                        ['key' => 'height', 'label' => $t('fields.height_px'), 'type' => 'number', 'min' => 180, 'max' => 800],
                        ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 48],
                    ],
                ],
            ],

            'site_logo' => [
                'type' => 'site_logo',
                'name' => $t('widgets.site_logo'),
                'category' => 'theme_parts',
                'icon' => 'fa fa-store',
                'defaults' => [
                    'content' => ['custom_image' => '', 'text_fallback' => '', 'link' => '/'],
                    'style' => ['align' => 'left', 'height' => '44', 'text_color' => '', 'font_size' => '22'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'custom_image', 'label' => $t('fields.custom_logo'), 'type' => 'media'],
                        ['key' => 'text_fallback', 'label' => $t('fields.logo_text_fallback'), 'type' => 'text'],
                        ['key' => 'link', 'label' => $t('fields.logo_link'), 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'height', 'label' => $t('fields.logo_height'), 'type' => 'number', 'min' => 20, 'max' => 140],
                        ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                        ['key' => 'font_size', 'label' => $t('fields.size_px'), 'type' => 'number', 'min' => 14, 'max' => 48],
                    ],
                ],
            ],

            'nav_menu' => [
                'type' => 'nav_menu',
                'name' => $t('widgets.nav_menu'),
                'category' => 'theme_parts',
                'icon' => 'fa fa-bars',
                'defaults' => [
                    'content' => ['mode' => 'custom', 'ti_menu_code' => 'main-menu', 'links' => $t('defaults.nav_links'), 'orientation' => 'horizontal'],
                    'style' => ['align' => 'right', 'link_color' => '', 'hover_color' => '', 'gap' => '20', 'font_size' => '15', 'font_weight' => '500'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'mode', 'label' => $t('fields.menu_source'), 'type' => 'select', 'options' => ['custom' => $t('fields.menu_custom'), 'ti_nav' => $t('fields.menu_ti')]],
                        ['key' => 'ti_menu_code', 'label' => $t('fields.ti_menu_code'), 'type' => 'select', 'options' => ['main-menu' => 'main-menu', 'footer-menu' => 'footer-menu']],
                        ['key' => 'links', 'label' => $t('fields.custom_links'), 'type' => 'textarea'],
                        ['key' => 'orientation', 'label' => $t('fields.orientation'), 'type' => 'select', 'options' => ['horizontal' => $t('fields.horizontal'), 'vertical' => $t('fields.vertical')]],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'link_color', 'label' => $t('fields.link_color'), 'type' => 'color'],
                        ['key' => 'hover_color', 'label' => $t('fields.hover_color'), 'type' => 'color'],
                        ['key' => 'gap', 'label' => $t('fields.item_gap'), 'type' => 'number', 'min' => 4, 'max' => 60],
                        ['key' => 'font_size', 'label' => $t('fields.size_px'), 'type' => 'number', 'min' => 12, 'max' => 28],
                    ],
                ],
            ],

            'social_links' => [
                'type' => 'social_links',
                'name' => $t('widgets.social_links'),
                'category' => 'theme_parts',
                'icon' => 'fa fa-share-alt',
                'defaults' => [
                    'content' => ['instagram' => 'https://instagram.com', 'facebook' => 'https://facebook.com', 'tiktok' => '', 'whatsapp' => ''],
                    'style' => ['align' => 'left', 'icon_color' => '', 'bg_color' => '#f1f5f9', 'size' => '38'],
                    'advanced' => self::defaultAdvanced(),
                ],
                'fields' => [
                    'content' => [
                        ['key' => 'instagram', 'label' => 'Instagram URL', 'type' => 'text'],
                        ['key' => 'facebook', 'label' => 'Facebook URL', 'type' => 'text'],
                        ['key' => 'tiktok', 'label' => 'TikTok URL', 'type' => 'text'],
                        ['key' => 'whatsapp', 'label' => 'WhatsApp URL', 'type' => 'text'],
                    ],
                    'style' => [
                        ['key' => 'align', 'label' => $t('fields.align'), 'type' => 'align'],
                        ['key' => 'icon_color', 'label' => $t('fields.icon_color'), 'type' => 'color'],
                        ['key' => 'bg_color', 'label' => $t('fields.circle_bg'), 'type' => 'color'],
                        ['key' => 'size', 'label' => $t('fields.size_px'), 'type' => 'number', 'min' => 24, 'max' => 64],
                    ],
                ],
            ],

            'ti_local_header' => self::tiWidget('ti_local_header', $t('widgets.ti_local_header'), 'fa fa-store', 'local-header'),
            'ti_local_search' => self::tiWidget('ti_local_search', $t('widgets.ti_local_search'), 'fa fa-search-location', 'local-search'),
            'ti_featured_items' => self::tiWidget('ti_featured_items', $t('widgets.ti_featured_items'), 'fa fa-fire', 'featured-items'),
            'ti_slider' => self::tiWidget('ti_slider', $t('widgets.ti_slider'), 'fa fa-images', 'slider', ['code' => 'home-slider'], [['key' => 'code', 'label' => $t('fields.slider_code'), 'type' => 'text']]),
            'ti_category_list' => self::tiWidget('ti_category_list', $t('widgets.ti_category_list'), 'fa fa-th-list', 'category-list', [], [], [
                'category_style' => 'pills',
            ], [
                ['key' => 'category_style', 'label' => $t('fields.ti_cat_style'), 'type' => 'select', 'options' => [
                    'pills' => $t('fields.ti_cat_pills'),
                    'chips' => $t('fields.ti_cat_chips'),
                    'underline' => $t('fields.ti_cat_underline'),
                ]],
            ]),
            'ti_menu_items' => self::tiWidget('ti_menu_items', $t('widgets.ti_menu_items'), 'fa fa-utensils', 'menu-item-list', [
                'isGrouped' => true,
                'showThumb' => false,
                'hideMenuSearch' => false,
                'hideUnavailableItems' => false,
            ], [
                ['key' => 'isGrouped', 'label' => $t('fields.ti_is_grouped'), 'type' => 'toggle'],
                ['key' => 'showThumb', 'label' => $t('fields.ti_show_thumb'), 'type' => 'toggle'],
                ['key' => 'hideMenuSearch', 'label' => $t('fields.ti_hide_search'), 'type' => 'toggle'],
                ['key' => 'hideUnavailableItems', 'label' => $t('fields.ti_hide_unavail'), 'type' => 'toggle'],
            ], [
                'menu_columns' => '2',
                'card_hover_lift' => true,
            ], [
                ['key' => 'menu_columns', 'label' => $t('fields.ti_menu_cols'), 'type' => 'select', 'options' => [
                    '2' => $t('fields.ti_cols_default'),
                    '1' => $t('fields.ti_cols_1'),
                    '3' => $t('fields.ti_cols_3'),
                ]],
                ['key' => 'card_hover_lift', 'label' => $t('fields.ti_hover_lift'), 'type' => 'toggle'],
            ]),
            'ti_cart_box' => self::tiWidget('ti_cart_box', $t('widgets.ti_cart_box'), 'fa fa-shopping-cart', 'cart-box'),
            'ti_fulfillment' => self::tiWidget('ti_fulfillment', $t('widgets.ti_fulfillment'), 'fa fa-motorcycle', 'fulfillment'),
            'ti_checkout' => self::tiWidget('ti_checkout', $t('widgets.ti_checkout'), 'fa fa-credit-card', 'checkout'),
            'ti_location_list' => self::tiWidget('ti_location_list', $t('widgets.ti_location_list'), 'fa fa-store-alt', 'location-list'),
            'ti_reviews' => self::tiWidget('ti_reviews', $t('widgets.ti_reviews'), 'fa fa-star-half-alt', 'review-list'),
            'ti_booking' => self::tiWidget('ti_booking', $t('widgets.ti_booking'), 'fa fa-calendar-check', 'booking'),
            'ti_contact' => self::tiWidget('ti_contact', $t('widgets.ti_contact'), 'fa fa-envelope', 'contact'),
            'ti_newsletter' => self::tiWidget('ti_newsletter', $t('widgets.ti_newsletter'), 'fa fa-paper-plane', 'newsletter-subscribe-form'),
        ];
    }

    private static function tiWidget(
        string $type,
        string $name,
        string $icon,
        string $component,
        array $defaultProps = [],
        array $extraFields = [],
        array $extraStyleDefaults = [],
        array $extraStyleFields = []
    ): array {
        $t = fn (string $k): string => LangHelper::t($k);

        return [
            'type' => $type,
            'name' => $name,
            'category' => 'tastyigniter',
            'icon' => $icon,
            'defaults' => [
                'content' => array_merge(['component' => $component, 'wrapper_title' => ''], $defaultProps),
                'style' => array_merge([
                    'theme_preset' => '',
                    'accent_color' => '',
                    'button_text_color' => '',
                    'bg_color' => '',
                    'card_bg' => '',
                    'text_color' => '',
                    'muted_color' => '',
                    'border_color' => '',
                    'font_family' => '',
                    'border_radius' => '14',
                    'card_shadow' => 'none',
                ], $extraStyleDefaults),
                'advanced' => self::defaultAdvanced(),
            ],
            'fields' => [
                'content' => array_merge([
                    ['key' => 'wrapper_title', 'label' => $t('fields.wrapper_title'), 'type' => 'text'],
                ], $extraFields),
                'style' => array_merge([
                    ['key' => 'theme_preset', 'label' => $t('fields.ti_theme_preset'), 'type' => 'select', 'options' => [
                        '' => $t('fields.ti_skin_inherit'),
                        'modern_light' => $t('fields.ti_skin_modern_light'),
                        'noir' => $t('fields.ti_skin_noir'),
                        'atelier_gold' => $t('fields.ti_skin_atelier_gold'),
                        'mint_fresh' => $t('fields.ti_skin_mint_fresh'),
                        'sunshine_pop' => $t('fields.ti_skin_sunshine_pop'),
                        'nordic_cyan' => $t('fields.ti_skin_nordic_cyan'),
                        'crimson_deals' => $t('fields.ti_skin_crimson_deals'),
                        'botanical_sage' => $t('fields.ti_skin_botanical_sage'),
                    ]],
                ], $extraStyleFields, [
                    ['key' => 'accent_color', 'label' => $t('fields.accent_cta'), 'type' => 'color'],
                    ['key' => 'button_text_color', 'label' => $t('fields.ti_btn_text_color'), 'type' => 'color'],
                    ['key' => 'bg_color', 'label' => $t('fields.container_bg'), 'type' => 'color'],
                    ['key' => 'card_bg', 'label' => $t('fields.card_bg'), 'type' => 'color'],
                    ['key' => 'text_color', 'label' => $t('fields.text_color'), 'type' => 'color'],
                    ['key' => 'muted_color', 'label' => $t('fields.ti_muted_color'), 'type' => 'color'],
                    ['key' => 'border_color', 'label' => $t('fields.border_color'), 'type' => 'color'],
                    ['key' => 'font_family', 'label' => $t('fields.font'), 'type' => 'font'],
                    ['key' => 'border_radius', 'label' => $t('fields.border_radius'), 'type' => 'number', 'min' => 0, 'max' => 36],
                    ['key' => 'card_shadow', 'label' => $t('fields.shadow'), 'type' => 'shadow'],
                ]),
            ],
        ];
    }

    public static function defaultAdvanced(): array
    {
        return [
            'padding' => ['top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px'],
            'margin' => ['top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px'],
            'hide_desktop' => false,
            'hide_tablet' => false,
            'hide_mobile' => false,
            'css_id' => '',
            'css_class' => '',
            'custom_css' => '',
        ];
    }

    public static function catalogForClient(): array
    {
        return [
            'categories' => [
                ['id' => 'basic', 'label' => LangHelper::t('categories.basic')],
                ['id' => 'restaurant', 'label' => LangHelper::t('categories.restaurant')],
                ['id' => 'tastyigniter', 'label' => LangHelper::t('categories.tastyigniter')],
                ['id' => 'theme_parts', 'label' => LangHelper::t('categories.theme_parts')],
            ],
            'sectionLayouts' => self::sectionLayouts(),
            'googleFonts' => array_keys(self::googleFonts()),
            'widgets' => self::widgets(),
        ];
    }
}
