<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_leads', function (Blueprint $table) {
            $table->timestamp('telegram_link_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_leads', function (Blueprint $table) {
            $table->dropColumn('telegram_link_sent_at');
        });
    }
};
