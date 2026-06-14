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
        // Unified Profiles Table (Replacing 10 separate child tables)
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            
            // Common Profile Fields
            $table->string('profile_title')->nullable();
            $table->string('profile_image')->nullable();
            $table->text('about_description')->nullable();
            
            // Common Social Links
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            
            // Common Highlights
            $table->string('highlight_one')->nullable();
            $table->string('highlight_two')->nullable();
            $table->string('highlight_three')->nullable();
            $table->json('accordions')->nullable(); // For flexible dynamic page sections

            // All Category-Specific Data stored as JSON (e.g. GST, Aadhaar, University Types, Intern CVs)
            $table->json('profile_data')->nullable();
            
            $table->timestamps();
        });

        // User Payments Table (PayU integration)
        Schema::create('user_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('reference')->unique();
            $table->bigInteger('amount_paise');
            $table->string('currency', 3)->default('INR');
            $table->string('selected_program')->nullable(); // registration, mentorship, growth
            $table->string('status')->default('draft'); // draft, pending, paid, failed
            $table->timestamps();
        });

        // Facilitated Deals (Success Fee tracking)
        Schema::create('facilitated_deals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('client_name');
            $table->decimal('deal_value', 15, 2);
            $table->decimal('success_fee_percent', 5, 2);
            $table->string('status')->default('pending_agreement'); // pending_agreement, invoice_sent, paid
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilitated_deals');
        Schema::dropIfExists('user_payments');
        Schema::dropIfExists('profiles');
    }
};
