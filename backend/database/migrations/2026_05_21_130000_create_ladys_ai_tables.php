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
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('risk_level', 32)->default('low');
            $table->json('detected_symptoms')->nullable();
            $table->timestamps();
        });

        if ($this->isMysql()) {
            DB::statement('ALTER TABLE ai_conversations ADD CONSTRAINT chk_ai_conversations_symptoms_json CHECK (detected_symptoms IS NULL OR JSON_TYPE(detected_symptoms) = \'OBJECT\')');
        }

        Schema::create('ai_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ai_conversation_id')->nullable()->constrained('ai_conversations')->nullOnDelete();
            $table->json('result')->nullable();
            $table->timestamps();
        });

        if ($this->isMysql()) {
            DB::statement('ALTER TABLE ai_predictions ADD CONSTRAINT chk_ai_predictions_result_json CHECK (`result` IS NULL OR JSON_TYPE(`result`) = \'OBJECT\')');
        }

        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE ai_predictions DROP CHECK chk_ai_predictions_result_json');
            DB::statement('ALTER TABLE ai_conversations DROP CHECK chk_ai_conversations_symptoms_json');
        }

        Schema::dropIfExists('ai_recommendations');
        Schema::dropIfExists('ai_predictions');
        Schema::dropIfExists('ai_conversations');
    }

    private function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }
};
