<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Http\Controllers;

use Igniter\Main\Classes\MediaLibrary;
use Igniter\User\Facades\AdminAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use RossiniPaolo\VisualBuilder\Services\LangHelper;
use Throwable;

class MediaApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        app()->setLocale(LangHelper::resolveUiLocale($request->query('ui_lang') ?: $request->input('ui_lang')));

        $folder = '/'.trim((string) $request->query('folder', '/'), '/');
        $search = trim((string) $request->query('search', ''));

        $library = resolve(MediaLibrary::class);
        $folders = $library->listAllFolders('/');
        $items = $library->fetchFiles($folder, ['name', 'asc'], [
            'search' => $search,
            'filter' => 'image',
        ]);

        $files = [];
        foreach ($items as $item) {
            $files[] = [
                'name' => $item->name,
                'path' => $item->path,
                'url' => $item->publicUrl ?: $library->getMediaUrl($item->path),
                'size' => $item->sizeToString(),
            ];
        }

        return response()->json([
            'ok' => true,
            'folder' => $folder,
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

            return response()->json([
                'ok' => true,
                'path' => $targetPath,
                'url' => $library->getMediaUrl($targetPath),
            ]);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function authorizeAdmin(): void
    {
        abort_unless(
            AdminAuth::isLogged() && AdminAuth::getUser()?->hasPermission('RossiniPaolo.VisualBuilder.Manage', false),
            403
        );
    }
}
