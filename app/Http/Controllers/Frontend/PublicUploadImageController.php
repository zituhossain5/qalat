<?php

namespace App\Http\Controllers\Frontend;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicUploadImageController
{
    public const FOLDERS = ['banner', 'users', 'settings'];

    public function __invoke(string $filename, string $folder): BinaryFileResponse
    {
        // Some deployments keep Laravel's public directory outside the static web root.
        abort_unless(in_array($folder, self::FOLDERS, true), 404);
        $directory = realpath(public_path('uploads/'.$folder));
        abort_if($directory === false, 404);

        $path = realpath($directory.DIRECTORY_SEPARATOR.$filename);
        abort_unless($path !== false && dirname($path) === $directory && is_file($path), 404);

        $type = @getimagesize($path)['mime'] ?? null;
        abort_unless(in_array($type, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true), 404);

        return response()->file($path, [
            'Content-Type' => $type,
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
