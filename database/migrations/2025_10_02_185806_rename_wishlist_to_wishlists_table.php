<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('wishlist') && !Schema::hasTable('wishlists')) {
            Schema::rename('wishlist', 'wishlists');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('wishlists') && !Schema::hasTable('wishlist')) {
            Schema::rename('wishlists', 'wishlist');
        }
    }
};
