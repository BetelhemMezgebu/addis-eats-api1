<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Rename the existing total_price column.
            $table->renameColumn('total_price', 'total_amount');

            // Add the delivery area.
            $table->string('delivery_area');

            // Change the default status for new orders.
            $table->string('status')->default('placed')->change();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('dish_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('quantity');

            // Store the dish price at the time of ordering.
            $table->unsignedInteger('unit_price');

            // Store quantity multiplied by unit price.
            $table->unsignedInteger('line_total');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('total_amount', 'total_price');

            $table->dropColumn('delivery_area');

            $table->string('status')->default('pending')->change();
        });
    }
};
