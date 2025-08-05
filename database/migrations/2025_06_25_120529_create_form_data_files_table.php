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
        Schema::create('form_data_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('form_data_id');
            $table->foreign('form_data_id')->references('id')->on('form_data')->onDelete('cascade');
            $table->string('qrcode_image_path')->nullable();
            $table->string('pass_1')->nullable();
            $table->string('pass_2')->nullable();
            $table->string('pass_3')->nullable();
            $table->string('apple_wallet_path')->nullable();
            $table->string('google_wallet_path')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_data_files');
    }
};
