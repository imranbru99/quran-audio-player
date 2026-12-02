<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recitation_plays', function (Blueprint $table) {
            $table->id();
            $table->string('reciter_name');
            $table->string('surah_name');
            $table->string('riwayah');
            $table->date('heard_on')->nullable();
            $table->unsignedInteger('paused_minute')->default(0);
            $table->boolean('finished')->default(false);
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recitation_plays');
    }
};
