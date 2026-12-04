<?php

// API-КОНТРОЛЛЕР ТРЕКОВ для React Native. ЧТО РЕДАКТИРОВАТЬ:
//  - добавь свои эндпоинты/поля; валидацию ($request->validate(...)); pagination perPage;
//  - store/update заполняют поля + жанры; после сохранения можно диспатчить Job с C-waveform.
namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    // GET /api/tracks?search=&genre=&per_page=
    public function index(Request $request): JsonResponse
    {
        $query = Track::query()->with('genres');

        if ($s = $request->string('search')->trim()->value()) {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$s}%")->orWhere('artist', 'like', "%{$s}%"));
        }

        if ($genre = $request->string('genre')->trim()->value()) {
            // фильтр по жанру через связь
            $query->whereHas('genres', fn ($q) => $q->where('name', $genre));
        }

        return response()->json($query->paginate($request->integer('per_page', 20)));
    }

    // GET /api/tracks/{track}
    public function show(Track $track): JsonResponse
    {
        return response()->json($track->load('genres'));
    }

    // POST /api/tracks   (multipart; file_path = уже сохранённый ТВОЙ файл)
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'artist' => ['nullable', 'string'],
            'album' => ['nullable', 'string'],
            'img' => ['nullable', 'string'],
            'file_path' => ['required', 'string'],   // ТВОЙ файл; проверь, что он твой/легальный
            'genres' => ['nullable', 'array'],
            'genres.*' => ['string'],
        ]);

        $track = Track::create($data);

        foreach (($data['genres'] ?? []) as $name) {
            $genre = Genre::firstOrCreate(['name' => strtolower(trim($name))]);
            $track->genres()->syncWithoutDetaching([$genre->id]);
        }

        // TODO: диспатч Job -> вызвать C `waveform` + FFmpeg -> сохранить duration/peak/rms/waveform

        return response()->json($track->load('genres'), 201);
    }
}
