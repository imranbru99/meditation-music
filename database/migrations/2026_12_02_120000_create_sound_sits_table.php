<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sound_sits', function (Blueprint $table) {
            $table->id();
            $table->string('piece_name');
            $table->string('instrument');
            $table->date('played_on')->nullable();
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('silence_after')->default(false);
            $table->string('player');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sound_sits');
    }
};
