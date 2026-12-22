<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Merge any legacy duplicate cart rows before enforcing the invariant.
        $duplicates = DB::table('cart_items')
            ->select('user_id', 'product_size_id')
            ->groupBy('user_id', 'product_size_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $rows = DB::table('cart_items')
                ->where('user_id', $duplicate->user_id)
                ->where('product_size_id', $duplicate->product_size_id)
                ->orderBy('id')
                ->get();
            $keep = $rows->first();
            DB::table('cart_items')->where('id', $keep->id)->update([
                'quantity' => $rows->sum('quantity'),
                'updated_at' => now(),
            ]);
            DB::table('cart_items')->whereIn('id', $rows->pluck('id')->slice(1))->delete();
        }

        Schema::table('cart_items', function (Blueprint $table) {
            $table->unique(['user_id', 'product_size_id'], 'cart_items_user_size_unique');
        });

        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->enum('discount_type', ['percent', 'fixed']);
            $table->decimal('discount_value', 12, 2);
            $table->decimal('minimum_order_amount', 12, 2)->default(0);
            $table->decimal('maximum_discount_amount', 12, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('promotion_id')->nullable()->after('user_id')->constrained('promotions')->nullOnDelete();
            $table->string('promotion_code', 50)->nullable()->after('promotion_id');
        });

        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->unique(['product_id', 'user_id'], 'product_reviews_product_user_unique');
        });

        $paymentDuplicates = DB::table('online_payments')
            ->select('order_id')
            ->groupBy('order_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();
        foreach ($paymentDuplicates as $duplicate) {
            $keepId = DB::table('online_payments')->where('order_id', $duplicate->order_id)->max('id');
            DB::table('online_payments')->where('order_id', $duplicate->order_id)->where('id', '<>', $keepId)->delete();
        }

        Schema::table('online_payments', function (Blueprint $table) {
            $table->unique('order_id', 'online_payments_order_unique');
            $table->string('gateway_response_code', 20)->nullable()->after('transaction_id');
            $table->string('gateway_transaction_status', 20)->nullable()->after('gateway_response_code');
        });
    }

    public function down(): void
    {
        Schema::table('online_payments', function (Blueprint $table) {
            $table->dropUnique('online_payments_order_unique');
            $table->dropColumn(['gateway_response_code', 'gateway_transaction_status']);
        });
        Schema::dropIfExists('product_reviews');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('promotion_id');
            $table->dropColumn('promotion_code');
        });
        Schema::dropIfExists('promotions');
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('cart_items_user_size_unique');
        });
    }
};
