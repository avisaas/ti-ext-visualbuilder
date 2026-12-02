<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Http\Controllers;

use Igniter\Admin\Classes\AdminController;
use Igniter\Admin\Facades\AdminMenu;
use Igniter\Admin\Facades\Template;
use RossiniPaolo\VisualBuilder\Models\VisualLayout;
use RossiniPaolo\VisualBuilder\Services\LangHelper;
use RossiniPaolo\VisualBuilder\Services\TemplateLibrary;
use RossiniPaolo\VisualBuilder\Services\ThemeBridge;

class Layouts extends AdminController
{
    protected null|string|array $requiredPermissions = 'RossiniPaolo.VisualBuilder.Manage';

    public function __construct()
    {
        parent::__construct();

        AdminMenu::setContext('visualbuilder', 'design');
    }

    public function index(): mixed
    {
        $uiLocale = LangHelper::resolveUiLocale(request()->query('ui_lang'));
        app()->setLocale($uiLocale);
        if (request()->has('ui_lang')) {
            cookie()->queue('vb_ui_lang', $uiLocale, 60 * 24 * 365);
        }

        Template::setTitle(LangHelper::t('admin.title'));
        Template::setHeading(LangHelper::t('admin.title'));

        $bridge = resolve(ThemeBridge::class);
        $themeCode = $bridge->getActiveThemeCode();
        $themePages = $bridge->getThemePages();

        $savedLayouts = VisualLayout::query()
            ->whereIn('theme_code', [$themeCode, '*'])
            ->get();

        $byKey = [];
        foreach ($savedLayouts as $item) {
            $key = $item->target_type.':'.$item->target_code;
            if (!isset($byKey[$key]) || ($item->theme_code === $themeCode && ($item->locale ?: '*') === '*')) {
                $byKey[$key] = $item;
            }
        }

        $customPages = VisualLayout::query()
            ->where('target_type', VisualLayout::TYPE_CUSTOM_PAGE)
            ->whereIn('theme_code', [$themeCode, '*'])
            ->orderByDesc('updated_at')
            ->get();

        $this->vars['uiLocale'] = $uiLocale;
        $this->vars['uiLocales'] = LangHelper::supportedUiLocales();
        $this->vars['themeCode'] = $themeCode;
        $this->vars['themeName'] = $bridge->getActiveTheme()?->getConfigValue('name') ?: $themeCode;
        $this->vars['themePages'] = $themePages;
        $this->vars['savedByKey'] = $byKey;
        $this->vars['customPages'] = $customPages;
        $this->vars['templates'] = TemplateLibrary::all();
        $this->vars['studioBaseUrl'] = admin_url('rossinipaolo/visualbuilder/studio');
        $this->vars['layoutsUrl'] = admin_url('rossinipaolo/visualbuilder/layouts');
        $this->vars['apiCreateUrl'] = admin_url('rossinipaolo/visualbuilder/api/create-page');
        $this->vars['apiToggleUrl'] = admin_url('rossinipaolo/visualbuilder/api/toggle');
        $this->vars['apiDeleteUrl'] = admin_url('rossinipaolo/visualbuilder/api/delete-page');

        return $this->makeView('rossinipaolo.visualbuilder::admin.layouts');
    }
}
