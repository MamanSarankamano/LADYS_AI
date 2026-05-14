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
        Schema::create('ladys_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('type', 64);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['created_at']);
        });

        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('remind_at');
            $table->string('title');
            $table->boolean('is_done')->default(false);
            $table->timestamps();

            $table->index('remind_at');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 120);
            $table->string('action', 32);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['table_name', 'created_at']);
        });

        Schema::create('auth_sessions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('refresh_token_hash', 255);
            $table->timestamp('expires_at');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index('expires_at');
        });

        if ($this->isMysql()) {
            DB::statement('ALTER TABLE auth_sessions ADD CONSTRAINT chk_auth_sessions_expiration CHECK (expires_at > created_at)');
        }
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE auth_sessions DROP CHECK chk_auth_sessions_expiration');
        }

        Schema::dropIfExists('auth_sessions');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('ladys_notifications');
    }

    private function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }
};
