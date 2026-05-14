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
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('created_at');
        });

        if ($this->isMysql()) {
            DB::statement('ALTER TABLE password_reset_tokens ADD CONSTRAINT chk_password_reset_expiration CHECK (expires_at IS NULL OR created_at IS NULL OR expires_at > created_at)');
        }
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE password_reset_tokens DROP CHECK chk_password_reset_expiration');
        }

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }

    private function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }
};
