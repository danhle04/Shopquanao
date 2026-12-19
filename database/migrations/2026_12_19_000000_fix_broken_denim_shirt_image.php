<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('product_images')
            ->where('image_url', 'like', '%photo-1603252110481-7cd5f2bd0f44%')
            ->update([
                'image_url' => 'https://images.unsplash.com/photo-1573662073208-1f58a071c756?auto=format&fit=crop&w=900&q=80',
            ]);
    }

    public function down(): void
    {
        DB::table('product_images')
            ->where('image_url', 'like', '%photo-1573662073208-1f58a071c756%')
            ->update([
                'image_url' => 'https://images.unsplash.com/photo-1603252110481-7cd5f2bd0f44?auto=format&fit=crop&w=900&q=80',
            ]);
    }
};
