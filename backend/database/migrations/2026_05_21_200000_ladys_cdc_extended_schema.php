<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->text('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable()->index();
                $table->timestamps();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'discrete_mode')) {
                $table->boolean('discrete_mode')->default(false)->after('status');
            }
            if (! Schema::hasColumn('users', 'preferred_locale')) {
                $table->string('preferred_locale', 16)->default('fr')->after('discrete_mode');
            }
            if (! Schema::hasColumn('users', 'notification_settings')) {
                $table->json('notification_settings')->nullable()->after('preferred_locale');
            }
        });

        Schema::create('anonymous_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->string('status', 32)->default('pending');
            $table->boolean('is_faq')->default(false);
            $table->foreignId('assigned_midwife_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'is_faq']);
        });

        Schema::create('anonymous_question_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anonymous_question_id')->constrained('anonymous_questions')->cascadeOnDelete();
            $table->foreignId('midwife_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('testimonial_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('testimonial_id')->constrained('testimonials')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();
        });

        Schema::create('testimonial_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('testimonial_id')->constrained('testimonials')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reaction_type', 32)->default('support');
            $table->timestamps();

            $table->unique(['testimonial_id', 'user_id']);
        });

        Schema::create('health_centers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('city', 120)->nullable();
            $table->string('country_code', 4)->default('GN');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone', 64)->nullable();
            $table->boolean('is_emergency_hotline')->default(false);
            $table->timestamps();

            $table->index(['latitude', 'longitude']);
        });

        Schema::create('coaching_paths', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('title');
            $table->string('type', 32);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('step_count')->default(5);
            $table->timestamps();
        });

        Schema::create('user_coaching_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coaching_path_id')->constrained('coaching_paths')->cascadeOnDelete();
            $table->unsignedSmallInteger('current_step')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'coaching_path_id']);
        });

        Schema::create('forum_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        Schema::create('forum_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forum_thread_id')->constrained('forum_threads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                if (! Schema::hasColumn('articles', 'category')) {
                    $table->string('category', 64)->default('menstruations')->after('slug');
                }
                if (! Schema::hasColumn('articles', 'locale')) {
                    $table->string('locale', 16)->default('fr')->after('category');
                }
            });
        }

        if (Schema::hasTable('videos')) {
            Schema::table('videos', function (Blueprint $table) {
                if (! Schema::hasColumn('videos', 'language_code')) {
                    $table->string('language_code', 16)->default('fr')->after('title');
                }
                if (! Schema::hasColumn('videos', 'kind')) {
                    $table->string('kind', 48)->default('medical')->after('language_code');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_posts');
        Schema::dropIfExists('forum_threads');
        Schema::dropIfExists('user_coaching_progress');
        Schema::dropIfExists('coaching_paths');
        Schema::dropIfExists('health_centers');
        Schema::dropIfExists('testimonial_reactions');
        Schema::dropIfExists('testimonial_comments');
        Schema::dropIfExists('anonymous_question_replies');
        Schema::dropIfExists('anonymous_questions');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'notification_settings')) {
                $table->dropColumn('notification_settings');
            }
            if (Schema::hasColumn('users', 'preferred_locale')) {
                $table->dropColumn('preferred_locale');
            }
            if (Schema::hasColumn('users', 'discrete_mode')) {
                $table->dropColumn('discrete_mode');
            }
        });

        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                if (Schema::hasColumn('articles', 'locale')) {
                    $table->dropColumn('locale');
                }
                if (Schema::hasColumn('articles', 'category')) {
                    $table->dropColumn('category');
                }
            });
        }

        if (Schema::hasTable('videos')) {
            Schema::table('videos', function (Blueprint $table) {
                if (Schema::hasColumn('videos', 'kind')) {
                    $table->dropColumn('kind');
                }
                if (Schema::hasColumn('videos', 'language_code')) {
                    $table->dropColumn('language_code');
                }
            });
        }

        Schema::dropIfExists('personal_access_tokens');
    }
};
