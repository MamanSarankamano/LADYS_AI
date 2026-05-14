<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('endpoint')->unique();
            $table->string('public_key', 255);
            $table->string('auth_token', 255);
            $table->string('content_encoding', 32)->default('aesgcm');
            $table->timestamps();

            $table->index('user_id');
        });

        Schema::create('fcm_device_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token', 512)->unique();
            $table->string('platform', 32)->default('android');
            $table->string('device_label', 120)->nullable();
            $table->timestamps();

            $table->index('user_id');
        });

        Schema::create('article_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->string('url', 2048);
            $table->string('mime_type', 128)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['article_id', 'sort_order']);
        });

        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                if (! Schema::hasColumn('articles', 'audio_url')) {
                    $table->string('audio_url', 2048)->nullable()->after('body');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('articles') && Schema::hasColumn('articles', 'audio_url')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->dropColumn('audio_url');
            });
        }

        Schema::dropIfExists('article_attachments');
        Schema::dropIfExists('fcm_device_tokens');
        Schema::dropIfExists('push_subscriptions');
    }
};
