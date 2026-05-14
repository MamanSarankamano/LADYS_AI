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
        Schema::create('menstrual_cycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('cycle_start');
            $table->date('cycle_end')->nullable();
            $table->unsignedSmallInteger('cycle_length_days')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'cycle_start']);
        });

        Schema::create('pregnancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('started_on');
            $table->date('expected_delivery_on')->nullable();
            $table->timestamps();
        });

        if ($this->isMysql()) {
            DB::statement('ALTER TABLE pregnancies ADD CONSTRAINT chk_pregnancies_delivery CHECK (expected_delivery_on IS NULL OR expected_delivery_on >= started_on)');
        }

        Schema::create('health_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('allergies')->nullable();
            $table->text('known_conditions')->nullable();
            $table->timestamps();

            $table->unique('user_id');
        });

        Schema::create('symptom_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('logged_on');
            $table->json('symptoms')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'logged_on']);
        });
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE pregnancies DROP CHECK chk_pregnancies_delivery');
        }

        Schema::dropIfExists('symptom_histories');
        Schema::dropIfExists('health_profiles');
        Schema::dropIfExists('pregnancies');
        Schema::dropIfExists('menstrual_cycles');
    }

    private function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }
};
