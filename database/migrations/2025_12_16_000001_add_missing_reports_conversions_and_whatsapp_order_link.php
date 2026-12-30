<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The app uses these, but no earlier migration created them. Databases that already have them are left alone.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->string('report_type', 50);
                $table->decimal('total_cost', 15, 2)->default(0);
                $table->decimal('profit', 15, 2)->default(0);
                $table->decimal('total_sales', 15, 2)->default(0);
                $table->decimal('cash_amount', 15, 2)->default(0);
                $table->decimal('card_amount', 15, 2)->default(0);
                $table->decimal('qris_amount', 15, 2)->default(0);
                $table->integer('transaction_count')->default(0);
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('inventory_conversions')) {
            Schema::create('inventory_conversions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('from_product_unit_id')->nullable()->constrained('product_units')->nullOnDelete();
                $table->foreignId('to_product_unit_id')->nullable()->constrained('product_units')->nullOnDelete();
                $table->integer('quantity_from');
                $table->integer('quantity_to');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('transactions', 'whatsapp_order_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->foreignId('whatsapp_order_id')->nullable()->constrained('whatsapp_orders')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Left in place: up() cannot tell whether these existed before it ran, and dropping them could delete real data.
    }
};
