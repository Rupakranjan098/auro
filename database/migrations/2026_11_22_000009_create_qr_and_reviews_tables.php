<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->enum('type', ['general', 'table', 'bill'])->default('table');
            $table->string('table_number')->nullable();
            $table->string('target_url');
            $table->unsignedInteger('scan_count')->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->unsignedInteger('google_clicks')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('code');
            $table->index('table_number');
        });

        Schema::create('qr_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_code_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('scanned_at');
            $table->boolean('converted_to_review')->default(false);
            $table->boolean('clicked_google_review')->default(false);
            $table->timestamps();

            $table->index('qr_code_id');
            $table->index('scanned_at');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_code_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->json('topics')->nullable(); // Food Quality, Service Quality, Ambience, etc.
            $table->text('suggested_review')->nullable();
            $table->text('final_review')->nullable();
            $table->string('language', 20)->default('en'); // en, hi, hinglish
            $table->boolean('clicked_google_review')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index('rating');
            $table->index('is_featured');
            $table->index('clicked_google_review');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('qr_scans');
        Schema::dropIfExists('qr_codes');
    }
};

