
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Customer who placed the order.
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Restaurant receiving the order.
            $table->foreignId('restaurant_id')
                ->constrained()
                ->cascadeOnDelete();

            // Current order status.
            $table->string('status')->default('pending');

            // Total order amount.
            $table->unsignedInteger('total_price');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
