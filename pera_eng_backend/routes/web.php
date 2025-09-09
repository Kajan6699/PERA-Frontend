<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn() => view('welcome'));

$streamPublic = function (string $path) {
    $disk = Storage::disk('public');
    $path = ltrim(preg_replace('#^storage/+#i', '', $path), '/');
    abort_unless($disk->exists($path), 404);
    $mime = $disk->mimeType($path) ?: 'application/octet-stream';
    $stream = $disk->readStream($path);
    return response()->stream(function () use ($stream) {
        fpassthru($stream);
        is_resource($stream) && fclose($stream);
    }, 200, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=31536000, immutable',
        'Access-Control-Allow-Origin' => '*',
    ]);
};

Route::get('/files/{path}', $streamPublic)->where('path', '.*');     // preferred
Route::get('/storage/{path}', fn($p) => $streamPublic($p))->where('path', '.*'); // back-compat
