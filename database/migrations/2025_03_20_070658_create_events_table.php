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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('eventName')->nullable();
            $table->string('eventEmail')->nullable();
            $table->date('startDate')->nullable();
            $table->date('endDate')->nullable();
            $table->datetime('eventDateTime')->nullable();
            $table->string('timeZone')->nullable();
            $table->text('eventImage')->nullable();
            $table->string('venue')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('website')->nullable();
            $table->string('eventStatus')->nullable();
            $table->enum('alert_type',['swal','bootstrap'])->default('bootstrap');
            $table->string('colour_code')->default('#000000');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
