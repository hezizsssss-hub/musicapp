<?php

// ТАБЛИЦА ТРЕКОВ. ЧТО РЕДАКТИРОВАТЬ:
//  - file_path: ПУТЬ К ТВОЕМУ ЛЕГАЛЬНОМУ АУДИО-ФАЙЛУ (storage/app/public/...). Музыку сам положи; здесь не скачивается.
//  - artist/album пока строкой; позже можно вынести в таблицы artists/albums.
//  - waveform/peak/rms/duration: ЗАПОЛНЯЮТСЯ C-CLI `waveform` + FFmpeg (см. native/waveform.c). Можно оставить null.
//  - колонки добавляй под свои поля; синхронизируй с app/Models/Track.php ($fillable).
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('artist')->nullable();
            $table->string('album')->nullable();
            $table->string('img')->nullable();          // обложка
            $table->string('file_path');                // ТВОЙ аудио-файл
            $table->unsignedInteger('duration')->nullable(); // секунды
            $table->float('peak')->nullable();          // из C-waveform
            $table->float('rms')->nullable();           // из C-waveform (громкость)
            $table->json('waveform')->nullable();       // из C-waveform (форма для UI)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
