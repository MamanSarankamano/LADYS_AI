<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS active_users');
        DB::statement("
            CREATE VIEW active_users AS
            SELECT
                id,
                first_name,
                last_name,
                name,
                email,
                created_at
            FROM users
            WHERE status = 'active'
              AND deleted_at IS NULL
        ");

        DB::statement('DROP VIEW IF EXISTS menstrual_cycle_stats');
        DB::statement('
            CREATE VIEW menstrual_cycle_stats AS
            SELECT
                user_id,
                COUNT(*) AS cycles_count,
                AVG(cycle_length_days) AS avg_cycle_length_days,
                MIN(cycle_length_days) AS min_cycle_length_days,
                MAX(cycle_length_days) AS max_cycle_length_days
            FROM menstrual_cycles
            WHERE cycle_length_days IS NOT NULL
            GROUP BY user_id
        ');
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS menstrual_cycle_stats');
        DB::statement('DROP VIEW IF EXISTS active_users');
    }
};
