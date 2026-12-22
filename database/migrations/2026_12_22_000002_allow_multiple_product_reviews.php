<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_reviews', function (Blueprint $table) {
            $table->dropUnique('product_reviews_product_user_unique');
        });
    }

    public function down(): void
    {
        DB::statement('DELETE FROM product_reviews WHERE id NOT IN (SELECT MAX(id) FROM product_reviews GROUP BY product_id, user_id)');
        Schema::table('product_reviews', function (Blueprint $table) {
            $table->unique(['product_id', 'user_id'], 'product_reviews_product_user_unique');
        });
    }
};
