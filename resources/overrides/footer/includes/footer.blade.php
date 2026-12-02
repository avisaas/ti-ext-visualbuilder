@php
    $vbRenderer = resolve(\RossiniPaolo\VisualBuilder\Services\LayoutRenderer::class);
    $vbHasPriv = \Igniter\User\Facades\AdminAuth::isLogged()
        && (bool) \Igniter\User\Facades\AdminAuth::getUser()?->hasPermission('RossiniPaolo.VisualBuilder.Manage', false);
    $vbIsEditor = request()->query('vb_editor') === '1' && $vbHasPriv;
    $vbTargetType = (string) request()->query('vb_type', '');
    $vbLocale = ($vbHasPriv && (request()->query('vb_editor') === '1' || request()->query('vb_preview') === '1'))
        ? (string) request()->query('vb_locale', app()->getLocale())
        : app()->getLocale();
    $vbFooterHtml = $vbRenderer->renderSlot('footer', $vbIsEditor, $vbTargetType, $vbLocale);
@endphp
@if($vbFooterHtml !== null)
    <div class="vb-slot vb-slot-footer" data-vb-slot="footer">{!! $vbFooterHtml !!}</div>
@elseif($vbOrig = resolve(\RossiniPaolo\VisualBuilder\Services\ThemeBridge::class)->getOriginalThemeIncludeFile('includes/footer.blade.php'))
    {!! app('view')->file($vbOrig, get_defined_vars())->render() !!}
@endif
