<?php

// API-МАРШРУТЫ (React Native ходит сюда). ЧТО РЕДАКТИРОВАТЬ:
//  - добавь свои роуты; оберни в auth:sanctum если будут аккаунты;
//  - /stream отдаёт ТВОЙ аудио-файл с HTTP range; проверь file_path + защити от path traversal!
use App\Http\Controllers\TrackController;
use App\Models\Track;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/tracks', [TrackController::class, 'index']);
Route::get('/tracks/{track}', [TrackController::class, 'show']);
Route::post('/tracks', [TrackController::class, 'store']);

// GET /api/stream/{track} -> аудио-поток. ЧТО РЕДАКТИРОВАТЬ: Content-Type, storage-диск, range-обработку.
// Для продакшна лучше отдавать медиа через nginx или S3/CDN.
Route::get('/stream/{track}', function (Track $track) {
    $path = Storage::disk('public')->path($track->file_path); // убедись, что $file_path внутри storage
    abort_unless(is_file($path), 404);

    // Laravel отдаёт файл; полноценный range-стриминг можно усилить/передать в nginx.
    return response()->file($path, [
        'Content-Type' => mime_content_type($path) ?: 'audio/mpeg',
        'Accept-Ranges' => 'bytes',
    ]);
});
