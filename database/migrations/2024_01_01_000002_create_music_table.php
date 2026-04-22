<?php
// database/migrations/2024_01_01_000002_create_music_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('music', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_fr');
            $table->string('description_en')->nullable();
            $table->string('description_fr')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('spotify_url')->nullable();
            $table->string('apple_music_url')->nullable();
            $table->integer('year')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('gallery', function (Blueprint $table) {
            $table->id();
            $table->string('caption_en')->nullable();
            $table->string('caption_fr')->nullable();
            $table->string('image');
            $table->string('type')->default('photo'); // photo | video
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_fr');
            $table->text('description_en')->nullable();
            $table->text('description_fr')->nullable();
            $table->string('icon')->default('fas fa-trophy'); // FontAwesome class
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform'); // youtube | tiktok | facebook | instagram
            $table->string('label_en');
            $table->string('label_fr');
            $table->string('description_en')->nullable();
            $table->string('description_fr')->nullable();
            $table->string('url');
            $table->string('icon')->default('fab fa-youtube');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Sous-liens par plateforme
        Schema::create('social_link_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('social_link_id')->constrained()->cascadeOnDelete();
            $table->string('label_en');
            $table->string('label_fr');
            $table->string('url');
            $table->string('icon')->default('fas fa-play-circle');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('event_type');
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // pending | confirmed | cancelled
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_link_items');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('gallery');
        Schema::dropIfExists('music');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('settings');
    }
};
