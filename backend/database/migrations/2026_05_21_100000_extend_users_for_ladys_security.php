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
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('name');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->text('phone')->nullable()->after('last_name');
            $table->string('status', 32)->default('active')->after('phone');
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('deleted_at');
            $table->index('status');
        });

        if ($this->isMysql()) {
            DB::statement('ALTER TABLE users ADD CONSTRAINT chk_users_password_hash_length CHECK (CHAR_LENGTH(`password`) >= 55)');
        }
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE users DROP CHECK chk_users_password_hash_length');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
            $table->dropIndex(['status']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['first_name', 'last_name', 'phone', 'status']);
        });
    }

    private function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }
};
