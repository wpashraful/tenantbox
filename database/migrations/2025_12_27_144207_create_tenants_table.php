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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->index(); // ইনডেক্স দিলে সার্চ ফাস্ট হবে
            
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            
            $table->string('property_unit'); 
            
            // Financial Info
            $table->decimal('rent_amount', 10, 2);
            $table->integer('due_date')->default(1); 
            
            // Deposit Info (দারুণ এডিশন!)
            $table->decimal('security_deposit', 10, 2)->default(0);
            $table->boolean('deposit_returned')->default(false);
            
            // Lease Info
            $table->date('lease_start')->nullable(); // এটা জরুরি, কারণ কবে থেকে ভাড়া শুরু সেটা না জানলে মোট বকেয়া বের করা যাবে না
            $table->date('lease_end')->nullable();
            
            $table->enum('status', ['active', 'vacated'])->default('active');
            
            $table->timestamps();
            $table->softDeletes(); // চমৎকার সিদ্ধান্ত!
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
