<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('referral_code', 20)->nullable()->unique();
            $table->foreignId('referred_by_user_id')->nullable()->constrained('users')->nullOnDelete();
        });

        foreach (DB::table('users')->orderBy('id')->get(['id']) as $user) {
            DB::table('users')->where('id', $user->id)->update([
                'referral_code' => 'KR' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
            ]);
        }

        Schema::table('promotions', function (Blueprint $table) {
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE promotions MODIFY discount_type ENUM('percent', 'fixed', 'shipping') NOT NULL");
        }
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_user_id');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE promotions MODIFY discount_type ENUM('percent', 'fixed') NOT NULL");
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by_user_id');
            $table->dropUnique(['referral_code']);
            $table->dropColumn('referral_code');
        });
    }
};
