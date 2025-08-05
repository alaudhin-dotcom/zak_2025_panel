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
        Schema::create('form_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->unsignedBigInteger('ticket_id');
            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            $table->tinyInteger('status')->unsigned();
            $table->string('serial_no')->nullable();
            $table->string('email')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->text('designation')->nullable();
            $table->text('organization')->nullable();
            $table->longText('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('pincode')->nullable();
            $table->string('phone')->nullable();
            $table->string('landline')->nullable();
            $table->text('website')->nullable();
            $table->text('profession')->nullable();
            $table->text('session')->nullable();
            $table->text('aia_number')->nullable();
            $table->string('city_of_residance')->nullable();
            $table->text('extra_1')->nullable();
            $table->text('extra_2')->nullable();
            $table->text('extra_3')->nullable();
            $table->dateTime('registered_at');
            $table->string('ip_address')->nullable();
            $table->text('comments')->nullable();
            $table->string('leads')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_data');
    }
};
