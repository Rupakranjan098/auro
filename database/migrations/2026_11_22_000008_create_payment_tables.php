<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('provider'); // razorpay, stripe, cashfree
            $table->string('key_id')->nullable();
            $table->text('encrypted_secret_key')->nullable();
            $table->text('encrypted_webhook_secret')->nullable();
            $table->enum('mode', ['test', 'live'])->default('test');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('extra_config')->nullable();
            $table->timestamps();

            $table->index('provider');
            $table->index('is_active');
            $table->index('is_default');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_id')->unique()->nullable();
            $table->string('gateway'); // razorpay, stripe, cashfree, cod
            $table->string('payment_method')->nullable(); // card, upi, netbanking, wallet, cash
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('INR');
            $table->enum('status', ['pending', 'processing', 'successful', 'failed', 'refunded'])->default('pending');
            $table->json('gateway_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->text('refund_reason')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index('transaction_id');
            $table->index('status');
            $table->index('gateway');
        });

        Schema::create('payment_webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('gateway');
            $table->string('event_id')->nullable();
            $table->string('event_type')->nullable();
            $table->longText('payload')->nullable();
            $table->enum('processing_status', ['received', 'processed', 'ignored', 'failed'])->default('received');
            $table->timestamp('processed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('gateway');
            $table->index('event_id');
            $table->index('processing_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhooks');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_gateways');
    }
};

