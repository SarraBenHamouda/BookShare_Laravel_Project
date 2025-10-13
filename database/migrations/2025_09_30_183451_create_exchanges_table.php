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
    {Schema::create('exchanges', function (Blueprint $table) {
        $table->id();

        // Livre offert (dans la wishlist de l'utilisateur)
        $table->unsignedBigInteger('offer_book_id');

        // Livre demandé (dans la wishlist d’un autre utilisateur)
        $table->unsignedBigInteger('request_book_id');

        // L’utilisateur qui propose l’échange
        $table->unsignedBigInteger('proposed_by_user_id');

        // Statut de la proposition
        $table->enum('status', ['proposed', 'accepted', 'declined'])->default('proposed');

        $table->timestamps();

        // Relations (FK)
        $table->foreign('offer_book_id')->references('id')->on('wishlist')->onDelete('cascade');
        $table->foreign('request_book_id')->references('id')->on('wishlist')->onDelete('cascade');
        $table->foreign('proposed_by_user_id')->references('id')->on('users')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchanges');
    }
};
