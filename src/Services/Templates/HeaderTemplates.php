<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services\Templates;

use RossiniPaolo\VisualBuilder\Services\Templates\TemplateFactory as TF;

class HeaderTemplates
{
    public static function all(bool $isIt): array
    {
        $makeShellHeader = function (
            string $id,
            string $accent,
            string $variant,
            string $brand,
            string $sectionBg = ''
        ) use ($isIt): array {
            $secStyle = $sectionBg !== ''
                ? ['background_type' => 'color', 'background_color' => $sectionBg]
                : ['background_type' => 'none'];

            return array_merge(TF::meta($id, 'header', $accent), [
                'payload' => [
                    'version' => 1,
                    'sections' => [
                        TF::section('sec_'.$id, 'cols-1', [
                            TF::col('col_'.$id, 100, [
                                TF::widget('w_'.$id, 'html', [
                                    'html' => TF::navShellHtml($variant, $isIt, $brand),
                                ]),
                            ]),
                        ], ['container' => 'boxed', 'gap' => '0px'], $secStyle, ['padding' => TF::pad('20', '16', '20', '16')]),
                    ],
                ],
            ]);
        };

        return [
            $makeShellHeader('header_atelier_floating', '#c9a646', 'obsidian', 'ATELIER', '#0d0d10'),
            $makeShellHeader('header_frosted_glass', '#94a3b8', 'glass', 'SELENE'),
            $makeShellHeader('header_clean', '#18181b', 'alabaster', 'BISTRO', '#f7f5f0'),
            $makeShellHeader('header_dark_luxury', '#9bb896', 'kyoto', 'KYOTO', '#111614'),
            $makeShellHeader('header_deliveroo_mint', '#b4532a', 'terracotta', 'OSTERIA', '#faf6f0'),
            $makeShellHeader('header_glovo_sunshine_pill', '#d19a66', 'espresso', 'BRASSERIE', '#14110f'),
            $makeShellHeader('header_ubereats_noir_bar', '#10b981', 'noir', 'NOIR', '#08080a'),
            $makeShellHeader('header_wolt_cyan_compact', '#e5c19b', 'burgundy', 'VELVET', '#140b0e'),
        ];
    }
}
