<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if user_id column doesn't exist before adding
        if (!Schema::hasColumn('payments', 'user_id')) {
            // Add user_id column (nullable initially for backfill)
            Schema::table('payments', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->after('id')->nullable()->index();
            });
        }
        
        // Backfill existing payments with user_id from their tenant
        DB::statement('
            UPDATE payments 
            SET user_id = (
                SELECT user_id 
                FROM tenants 
                WHERE tenants.id = payments.tenant_id
            )
            WHERE user_id IS NULL
        ');
        
        // Now make user_id non-nullable
        DB::statement('
            ALTER TABLE payments 
            MODIFY COLUMN user_id BIGINT UNSIGNED NOT NULL
        ');
        
        // Add foreign key constraint
        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
