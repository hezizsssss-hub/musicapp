<?php

// МОДЕЛЬ ПЛЕЙЛИСТА. ЧТО РЕДАКТИРОВАТЬ: добавь поля/user_id если нужно.
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Playlist extends Model
{
    protected $fillable = ['name'];

    public function tracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class, 'playlist_track')
            ->withPivot('position')
            ->orderBy('playlist_track.position');
    }
}
