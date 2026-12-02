<?php

declare(strict_types=1);

use Igniter\Flame\Support\Facades\Igniter;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use RossiniPaolo\VisualBuilder\Http\Controllers\AssetController;
use RossiniPaolo\VisualBuilder\Http\Controllers\MediaApiController;
use RossiniPaolo\VisualBuilder\Http\Controllers\StudioController;

Route::middleware(config('igniter-routes.middleware', ['web', 'igniter']))
    ->domain(config('igniter-routes.domain'))
    ->prefix(Igniter::uri())
    ->group(function (Router $router): void {
        $router->get('rossinipaolo/visualbuilder/assets/{file}', [AssetController::class, 'show'])
            ->where('file', '[A-Za-z0-9._-]+')
            ->name('rossinipaolo.visualbuilder.assets');
        $router->get('rossinipaolo/visualbuilder/media/{path}', [MediaApiController::class, 'serve'])
            ->where('path', '[A-Za-z0-9._\/-]+')
            ->name('rossinipaolo.visualbuilder.media');
    });

Route::middleware(config('igniter-routes.adminMiddleware', ['web', 'igniter', 'igniter:admin']))
    ->domain(config('igniter-routes.adminDomain'))
    ->prefix(Igniter::adminUri())
    ->group(function (Router $router): void {
        $router->get('rossinipaolo/visualbuilder/studio', [StudioController::class, 'index'])
            ->name('rossinipaolo.visualbuilder.studio');
        $router->get('rossinipaolo/visualbuilder/api/state', [StudioController::class, 'state']);
        $router->post('rossinipaolo/visualbuilder/api/save', [StudioController::class, 'save']);
        $router->post('rossinipaolo/visualbuilder/api/toggle', [StudioController::class, 'toggle']);
        $router->post('rossinipaolo/visualbuilder/api/create-page', [StudioController::class, 'createPage']);
        $router->post('rossinipaolo/visualbuilder/api/delete-page', [StudioController::class, 'deletePage']);
        $router->post('rossinipaolo/visualbuilder/api/restore-revision', [StudioController::class, 'restoreRevision']);
        $router->post('rossinipaolo/visualbuilder/api/render-widget', [StudioController::class, 'renderWidget']);
        $router->get('rossinipaolo/visualbuilder/api/media', [MediaApiController::class, 'index']);
        $router->post('rossinipaolo/visualbuilder/api/media/upload', [MediaApiController::class, 'upload']);
    });
