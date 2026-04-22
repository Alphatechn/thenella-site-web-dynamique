<?php
// database/migrations/2024_01_01_000001_create_biography_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('biography', function (Blueprint $table) {
            $table->id();
            $table->string('name_en')->default('Bonog Thérèse Ornella');
            $table->string('name_fr')->default('Bonog Thérèse Ornella');
            $table->text('bio_en');
            $table->text('bio_fr');
            $table->string('hero_title_en')->default('THENELLA');
            $table->string('hero_title_fr')->default('THENELLA');
            $table->string('hero_subtitle_en')->default('Cameroonian Gospel Artist · Evangelist · Worship Leader');
            $table->string('hero_subtitle_fr')->default('Artiste Gospel Camerounaise · Évangéliste · Leader de Louange');
            $table->string('hero_tagline_en')->nullable();
            $table->string('hero_tagline_fr')->nullable();
            $table->string('photo')->nullable();
            $table->string('hero_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('biography'); }
};
