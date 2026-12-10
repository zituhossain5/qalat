<?php

namespace App\Http\Controllers\Frontend;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BannerImageController
{
    public function __invoke(string $filename): BinaryFileResponse
    {
        // Some deployments keep Laravel's public directory outside the static web root.
        $directory = realpath(base_path('public/uploads/banner'));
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
