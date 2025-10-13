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
        Schema::table('meetups', function (Blueprint $table) {
            $table->string('cover_image')->nullable();
            $table->enum('type', ['book_exchange', 'reading_circle', 'author_meet', 'book_launch'])->default('book_exchange');
            $table->integer('current_participants')->default(0);
            $table->boolean('is_public')->default(true);
            $table->json('tags')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meetups', function (Blueprint $table) {
            $table->dropColumn(['cover_image', 'type', 'current_participants', 'is_public', 'tags']);
        });
    }
};
