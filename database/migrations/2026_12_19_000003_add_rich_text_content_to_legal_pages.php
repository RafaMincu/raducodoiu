<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legal_pages', function (Blueprint $table) {
            $table->renameColumn('markdown', 'content');
        });

        Schema::table('legal_pages', function (Blueprint $table) {
            $table->string('format')->default('markdown');
        });
    }

    public function down(): void
    {
        Schema::table('legal_pages', function (Blueprint $table) {
            $table->dropColumn('format');
        });

        Schema::table('legal_pages', function (Blueprint $table) {
            $table->renameColumn('content', 'markdown');
        });
    }
};
