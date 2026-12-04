<?php

// МОДЕЛЬ ТРЕКА. ЧТО РЕДАКТИРОВАТЬ:
//  - $fillable: синхронизируй с колонками миграции tracks.
//  - casts: waveform -> array (json); duration/peak/rms типы.
//  - genres(): belongsToMany через music_genre.
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Track extends Model
{
    protected $fillable = [
        'title', 'artist', 'album', 'img', 'file_path',
        'duration', 'peak', 'rms', 'waveform',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'peak' => 'float',
            'rms' => 'float',
            'waveform' => 'array',
        ];
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'music_genre');
    }
}
