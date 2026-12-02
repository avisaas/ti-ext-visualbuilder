<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Http\Controllers;

use Igniter\Main\Classes\MediaLibrary;
use Igniter\User\Facades\AdminAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RossiniPaolo\VisualBuilder\Services\LangHelper;
use Throwable;

class MediaApiController extends Controller
{
    private const MIME_TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
    ];

    public function serve(string $path): Response
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, "\0") || str_contains($cleanPath, '..')) {
            abort(404);
        }

        $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
        if (!isset(self::MIME_TYPES[$ext])) {
            abort(404);
        }

        $bytes = null;
        try {
            $library = resolve(MediaLibrary::class);
            if ($library->exists($cleanPath)) {
                $bytes = $library->get($cleanPath);
            }
        } catch (Throwable) {
            $bytes = null;
        }

        if (!is_string($bytes) || $bytes === '') {
            $disk = Storage::disk('public');
            foreach (['media/uploads/'.$cleanPath, $cleanPath] as $candidate) {
                if ($disk->exists($candidate)) {
                    $bytes = $disk->get($candidate);
                    break;
                }
            }
        }

        if (!is_string($bytes) || $bytes === '') {
            abort(404);
        }

        $headers = [
            'Content-Type' => self::MIME_TYPES[$ext],
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ];
        if ($ext === 'svg') {
            $headers['Content-Security-Policy'] = 'sandbox';
        }

        return response($bytes, 200, $headers);
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        app()->setLocale(LangHelper::resolveUiLocale($request->query('ui_lang') ?: $request->input('ui_lang')));

        $requestedFolder = trim((string) $request->query('folder', ''));
        $search = trim((string) $request->query('search', ''));

        $library = resolve(MediaLibrary::class);
        if ($request->boolean('fresh')) {
            $library->resetCache();
        }

        $folders = ['/'];
        foreach ($library->listAllFolders('/') as $rawFolder) {
            $rel = '/'.trim($library->getMediaRelativePath((string) $rawFolder), '/');
            if (!in_array($rel, $folders, true)) {
                $folders[] = $rel;
            }
        }
        if (!in_array('/visualbuilder', $folders, true) && $library->exists('visualbuilder')) {
            $folders[] = '/visualbuilder';
        }

        $targetFolders = ($requestedFolder !== '' && $requestedFolder !== 'all')
            ? ['/'.trim($requestedFolder, '/')]
            : $folders;

        $seen = [];
        $allItems = [];
        foreach ($targetFolders as $dir) {
            try {
                $items = $library->fetchFiles($dir, ['lastModified', 'desc'], [
                    'search' => $search,
                    'filter' => 'image',
                ]);
                foreach ($items as $item) {
                    $itemPath = ltrim((string) $item->path, '/');
                    if (isset($seen[$itemPath])) {
                        continue;
                    }
                    $seen[$itemPath] = true;
                    $allItems[] = $item;
                }
            } catch (Throwable) {
                // Skip unreadable folder safely
            }
        }

        usort($allItems, static fn ($a, $b): int => ((int) ($b->lastModified ?? 0)) <=> ((int) ($a->lastModified ?? 0)));

        $files = [];
        foreach ($allItems as $item) {
            $relPath = ltrim((string) $item->path, '/');
            $files[] = [
                'name' => $item->name,
                'path' => $relPath,
                'url' => $this->mediaPublicUrl($relPath),
                'size' => $item->sizeToString(),
                'last_modified' => (int) ($item->lastModified ?? 0),
            ];
        }

        return response()->json([
            'ok' => true,
            'folder' => $requestedFolder !== '' ? '/'.trim($requestedFolder, '/') : 'all',
            'folders' => $folders,
            'files' => $files,
        ]);
    }

    public function upload(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        app()->setLocale(LangHelper::resolveUiLocale($request->query('ui_lang') ?: $request->input('ui_lang')));

        $file = $request->file('file');
        if (!$file || !$file->isValid()) {
            return response()->json(['error' => LangHelper::t('runtime.err_invalid_file')], 422);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return response()->json(['error' => LangHelper::t('runtime.err_invalid_ext')], 422);
        }

        if ($file->getSize() > 8 * 1024 * 1024) {
            return response()->json(['error' => LangHelper::t('runtime.err_max_size')], 422);
        }

        $folder = trim((string) $request->input('folder', 'visualbuilder'), '/');
        $folder = preg_replace('/[^A-Za-z0-9_\/-]/', '', $folder) ?: 'visualbuilder';

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $targetPath = $folder.'/'.$baseName.'-'.substr(md5((string) microtime(true)), 0, 6).'.'.$ext;

        try {
            $library = resolve(MediaLibrary::class);
            if ($folder !== '' && !$library->exists($folder)) {
                $library->makeFolder($folder);
            }

            $contents = file_get_contents($file->getRealPath());
            $library->put($targetPath, $contents);
            $library->resetCache();

            return response()->json([
                'ok' => true,
                'name' => basename($targetPath),
                'path' => $targetPath,
                'url' => $this->mediaPublicUrl($targetPath),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function mediaPublicUrl(string $path): string
    {
        $clean = ltrim(str_replace('\\', '/', $path), '/');
        $segments = array_filter(explode('/', $clean), static fn (string $s): bool => $s !== '');
        $encoded = implode('/', array_map('rawurlencode', $segments));

        return url('rossinipaolo/visualbuilder/media/'.$encoded);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(
            AdminAuth::isLogged() && AdminAuth::getUser()?->hasPermission('RossiniPaolo.VisualBuilder.Manage', false),
            403
        );
    }
}
