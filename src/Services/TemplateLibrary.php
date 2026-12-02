<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

use RossiniPaolo\VisualBuilder\Services\Templates\CartLocationsTemplates;
use RossiniPaolo\VisualBuilder\Services\Templates\ContactLandingTemplates;
use RossiniPaolo\VisualBuilder\Services\Templates\FooterTemplates;
use RossiniPaolo\VisualBuilder\Services\Templates\HeaderTemplates;
use RossiniPaolo\VisualBuilder\Services\Templates\HomeTemplates;
use RossiniPaolo\VisualBuilder\Services\Templates\MenuTemplates;
use RossiniPaolo\VisualBuilder\Services\Templates\ReservationTemplates;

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

        return array_merge(
            HomeTemplates::all($isIt),
            MenuTemplates::all($isIt),
            ReservationTemplates::all($isIt),
            CartLocationsTemplates::all($isIt),
            ContactLandingTemplates::all($isIt),
            HeaderTemplates::all($isIt),
            FooterTemplates::all($isIt)
        );
    }
}
