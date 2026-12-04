<?php

// ПЛЕЙЛИСТЫ. ЧТО РЕДАКТИРОВАТЬ: добавь поля (описание/обложка); привяжи user_id если будут аккаунты.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playlists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete(); // <— если auth
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playlists');
    }
};
