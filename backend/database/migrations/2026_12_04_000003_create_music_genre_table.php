<?php

// СВЯЗЬ many-to-many tracks <-> genres (один трек может иметь несколько жанров).
// ЧТО РЕДАКТИРОВАТЬ: ничего; заполняется $track->genres()->attach()/sync()/syncWithoutDetaching().
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_genre', function (Blueprint $table) {
            $table->foreignId('track_id')->constrained('tracks')->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained('genres')->cascadeOnDelete();
            $table->primary(['track_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_genre');
    }
};
