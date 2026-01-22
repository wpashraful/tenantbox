<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->integer('reminder_day')->default(1)->after('auto_email_enabled')
                ->comment('Day of month to send reminder (1-31)');
            $table->time('reminder_time')->default('09:00:00')->after('reminder_day')
                ->comment('Time of day to send reminder (HH:MM:SS)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['reminder_day', 'reminder_time']);
        });
    }
};
