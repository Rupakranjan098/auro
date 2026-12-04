<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create restaurant_tables table
        if (!Schema::hasTable('restaurant_tables')) {
            Schema::create('restaurant_tables', function (Blueprint $table) {
                $table->id();
                $table->string('table_number')->unique();
                $table->string('name')->nullable();
                $table->unsignedSmallInteger('capacity')->default(4);
                $table->string('seating_area')->default('Main Dining');
                $table->enum('status', ['available', 'occupied', 'reserved'])->default('available');
                $table->boolean('is_active')->default(true);
                $table->foreignId('qr_code_id')->nullable()->constrained('qr_codes')->nullOnDelete();
                $table->timestamps();

                $table->index('table_number');
                $table->index('status');
                $table->index('is_active');
            });
        }

        // 2. Add restaurant_table_id to orders table and expand order_status enum
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'restaurant_table_id')) {
                $table->foreignId('restaurant_table_id')->nullable()->after('table_number')->constrained('restaurant_tables')->nullOnDelete();
            }
        });

        // Modify order_status enum to include pending, accepted, preparing, ready, completed, delivered, cancelled
        DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('pending', 'accepted', 'preparing', 'ready', 'completed', 'delivered', 'cancelled', 'received') NOT NULL DEFAULT 'pending'");

        // Normalize existing 'received' to 'pending'
        DB::table('orders')->where('order_status', 'received')->update(['order_status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'restaurant_table_id')) {
                $table->dropForeign(['restaurant_table_id']);
                $table->dropColumn('restaurant_table_id');
            }
        });

        Schema::dropIfExists('restaurant_tables');
    }
};
