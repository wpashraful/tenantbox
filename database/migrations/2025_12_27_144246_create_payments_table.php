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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            
            $table->decimal('amount', 10, 2);
            $table->date('payment_date'); 
            
            // মাসের ১ তারিখে ফোর্স করবেন কন্ট্রোলারে
            $table->date('rent_month'); 
            
            $table->string('payment_method')->nullable();
            // ম্যানুয়াল এন্ট্রির জন্য ডিফল্ট completed রাখা ভালো
            $table->enum('status', ['pending', 'completed', 'failed'])->default('completed'); 
            
            $table->text('notes')->nullable();
            
            // Receipt Logic
            $table->string('receipt_number')->unique()->nullable();
            $table->boolean('receipt_sent')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexing
            $table->index(['tenant_id', 'rent_month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
