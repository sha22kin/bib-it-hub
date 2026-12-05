<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Image columns hold either an upload on the public disk or a template image under assets/. */
trait HasMediaPaths
{
    public static function fileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/'.$path);
    }

    public static function deleteFile(?string $path): void
    {
        if ($path && ! Str::startsWith($path, 'assets/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
