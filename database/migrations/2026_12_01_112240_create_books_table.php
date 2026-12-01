<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publisher_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('slug')->unique();
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('sku', 64)->unique();
            $table->string('edition')->nullable();
            $table->string('language', 64)->default('English');
            $table->string('format', 64)->default('Paperback');
            $table->unsignedInteger('pages')->nullable();
            $table->string('dimensions')->nullable();
            $table->decimal('weight_kg', 8, 3)->nullable();
            $table->date('publication_date')->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->text('description')->nullable();
            $table->longText('excerpt')->nullable();
            $table->decimal('cost_price', 12, 2)->default(0);
            $table->decimal('price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->enum('status', ['draft','review','approved','published','scheduled','unpublished','archived'])->default('draft');
            $table->enum('availability', ['in_stock','low_stock','out_of_stock','pre_order','coming_soon','discontinued'])->default('in_stock');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_new_arrival')->default(false);
            $table->boolean('is_digital')->default(false);
            $table->string('digital_file')->nullable();
            $table->unsignedInteger('download_limit')->nullable();
            $table->unsignedInteger('download_expiry_days')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->unsignedInteger('min_stock')->default(5);
            $table->unsignedInteger('max_stock')->default(100);
            $table->unsignedInteger('reorder_qty')->default(10);
            $table->unsignedInteger('safety_stock')->default(2);
            $table->unsignedInteger('lead_time_days')->default(7);
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['status','published_at']);
            $table->index('availability');
            $table->index('title');
        });
    }
    public function down(): void { Schema::dropIfExists('books'); }
};
