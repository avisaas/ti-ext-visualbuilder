@php
    $vbRenderer = resolve(\RossiniPaolo\VisualBuilder\Services\LayoutRenderer::class);
    $vbHasPriv = \Igniter\User\Facades\AdminAuth::isLogged()
        && (bool) \Igniter\User\Facades\AdminAuth::getUser()?->hasPermission('RossiniPaolo.VisualBuilder.Manage', false);
    $vbIsEditor = request()->query('vb_editor') === '1' && $vbHasPriv;
    $vbTargetType = (string) request()->query('vb_type', '');
    $vbLocale = ($vbHasPriv && (request()->query('vb_editor') === '1' || request()->query('vb_preview') === '1'))
        ? (string) request()->query('vb_locale', app()->getLocale())
        : app()->getLocale();
    $vbHeaderHtml = $vbRenderer->renderSlot('header', $vbIsEditor, $vbTargetType, $vbLocale);
@endphp
@if($vbHeaderHtml !== null)
    <div class="vb-slot vb-slot-header" data-vb-slot="header">{!! $vbHeaderHtml !!}</div>
@elseif($vbOrig = resolve(\RossiniPaolo\VisualBuilder\Services\ThemeBridge::class)->getOriginalThemeIncludeFile('includes/header.blade.php'))
    {!! app('view')->file($vbOrig, get_defined_vars())->render() !!}
@endif
