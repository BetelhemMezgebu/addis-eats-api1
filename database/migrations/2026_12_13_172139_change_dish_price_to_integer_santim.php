
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Convert existing Birr values into santim.
        DB::table('dishes')->update([
            'price' => DB::raw('ROUND(price * 100)')
        ]);

        // Change the column to an integer.
        Schema::table('dishes', function (Blueprint $table) {
            $table->unsignedInteger('price')->change();
        });
    }

    public function down(): void
    {
        // Convert santim back into Birr.
        DB::table('dishes')->update([
            'price' => DB::raw('price / 100')
        ]);

        Schema::table('dishes', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->change();
        });
    }
};
