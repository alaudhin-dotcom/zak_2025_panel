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
        Schema::create('user_unread_counts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receiver_id'); // User receiving messages
            $table->unsignedBigInteger('sender_id');   // User sending messages
            $table->integer('unread_count')->default(0);
            $table->timestamps();

            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['receiver_id', 'sender_id']); // Ensures unique sender-receiver pair
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_unread_counts');
    }
};
