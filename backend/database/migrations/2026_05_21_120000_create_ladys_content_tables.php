<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('body')->nullable();
            $table->boolean('is_valid')->default(false);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('is_valid');
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('video_url', 2048);
            $table->boolean('is_valid')->default(false);
            $table->timestamps();

            $table->index('is_valid');
        });

        if ($this->isMysql()) {
            DB::statement("ALTER TABLE videos ADD CONSTRAINT chk_videos_url_https CHECK (video_url REGEXP '^https?://')");
        }

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_valid')->default(false);
            $table->boolean('is_anonymous')->default(true);
            $table->timestamps();

            $table->index('is_valid');
        });
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE videos DROP CHECK chk_videos_url_https');
        }

        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('articles');
    }

    private function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }
};
