<?php

// СВЯЗЬ many-to-many playlists <-> tracks + ПОРЯДОК (position). ЧТО РЕДАКТИРОВАТЬ: ничего обязательного.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playlist_track', function (Blueprint $table) {
            $table->foreignId('playlist_id')->constrained('playlists')->cascadeOnDelete();
            $table->foreignId('track_id')->constrained('tracks')->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0); // порядок в плейлисте
            $table->primary(['playlist_id', 'track_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playlist_track');
    }
};
