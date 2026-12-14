<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_leads', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->text('phone');
            $table->text('age');
            $table->text('height_cm')->nullable();
            $table->text('weight_kg')->nullable();
            $table->text('sex')->nullable();
            $table->longText('answers');
            $table->timestamp('consent_at');
            $table->timestamp('delete_after')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_leads');
    }
};
