<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_tables', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_tables', 'qr_token')) {
                $table->string('qr_token', 64)->nullable()->unique()->after('table_number');
            }
        });

        DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('pending', 'accepted', 'preparing', 'ready', 'served', 'completed', 'delivered', 'cancelled', 'received') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('restaurant_tables', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant_tables', 'qr_token')) {
                $table->dropColumn('qr_token');
            }
        });
    }
};
