<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('tracking_number')->unique();
            $table->string('delivery_method')->default('standard');
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['pending','ready_for_pickup','assigned','picked_up','dispatched','in_transit','arrived_at_destination','out_for_delivery','delivered','failed','rescheduled','returned'])->default('pending')->index();
            $table->string('recipient_name')->nullable();
            $table->string('recipient_phone')->nullable();
            $table->json('delivery_address')->nullable();
            $table->text('delivery_instructions')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->string('failure_reason')->nullable();
            $table->string('proof_type')->nullable();
            $table->string('proof_path')->nullable();
            $table->string('recipient_signature_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('delivery_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->string('description')->nullable();
            $table->string('location')->nullable();
            $table->boolean('customer_visible')->default(true);
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('delivery_status_histories'); Schema::dropIfExists('deliveries'); }
};
