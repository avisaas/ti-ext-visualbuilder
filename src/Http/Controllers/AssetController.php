<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class AssetController extends Controller
{
    private const ALLOWED = [
        'studio.css' => ['css/studio.css', 'text/css; charset=UTF-8'],
        'studio.js' => ['js/studio.js', 'application/javascript; charset=UTF-8'],
        'editor-overlay.css' => ['css/editor-overlay.css', 'text/css; charset=UTF-8'],
        'editor-overlay.js' => ['js/editor-overlay.js', 'application/javascript; charset=UTF-8'],
        'runtime.css' => ['css/runtime.css', 'text/css; charset=UTF-8'],
        'runtime.js' => ['js/runtime.js', 'application/javascript; charset=UTF-8'],
    ];

    public function show(string $file): Response
    {
        abort_unless(isset(self::ALLOWED[$file]), 404);

        [$relPath, $mime] = self::ALLOWED[$file];
        $fullPath = dirname(__DIR__, 3).'/resources/assets/'.$relPath;
        abort_unless(is_file($fullPath), 404);

        return response(file_get_contents($fullPath), 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
