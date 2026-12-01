<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->enum('status', ['awaiting_payment','pending_payment','confirmed','processing','picking','picked','packing','packed','ready_for_dispatch','assigned_to_courier','dispatched','in_transit','out_for_delivery','delivered','completed','delivery_failed','cancelled','return_requested','returned','refunded'])->default('awaiting_payment')->index();
            $table->enum('payment_status', ['pending','initiated','awaiting_confirmation','paid','partially_paid','failed','cancelled','refunded','partially_refunded'])->default('pending')->index();
            $table->string('payment_method')->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_total', 12, 2)->default(0);
            $table->decimal('tax_total', 12, 2)->default(0);
            $table->decimal('delivery_total', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->json('shipping_address');
            $table->json('billing_address')->nullable();
            $table->text('delivery_instructions')->nullable();
            $table->string('delivery_method')->nullable();
            $table->foreignId('warehouse_id')->nullable();
            $table->timestamp('placed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
