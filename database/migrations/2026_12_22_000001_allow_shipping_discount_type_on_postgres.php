<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE promotions DROP CONSTRAINT IF EXISTS promotions_discount_type_check');
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_discount_type_check CHECK (discount_type IN ('percent', 'fixed', 'shipping'))");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE promotions DROP CONSTRAINT IF EXISTS promotions_discount_type_check');
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_discount_type_check CHECK (discount_type IN ('percent', 'fixed'))");
        }
    }
};
