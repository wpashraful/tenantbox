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
        Schema::table('tenants', function (Blueprint $table) {
            // Document storage fields (JSON format for flexibility)
            $table->json('nid_document')->nullable()->after('status');
            $table->json('photo')->nullable()->after('nid_document');
            $table->json('agreement_document')->nullable()->after('photo');
            $table->json('additional_documents')->nullable()->after('agreement_document');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['nid_document', 'photo', 'agreement_document', 'additional_documents']);
        });
    }
};
