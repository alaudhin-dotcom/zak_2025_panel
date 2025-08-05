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
        Schema::create('wallet_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->unsignedBigInteger('ticket_id');
            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            $table->text('apple_header_banner')->nullable();
            $table->string('event_description')->nullable();
            $table->string('agenda_url')->nullable();
            $table->date('venue_link')->nullable();
            $table->string('calendar_link')->nullable();
            $table->string('latitude_longitude')->nullable();
            $table->longText('about_event')->nullable();
            $table->string('bgcolor')->nullable();
            $table->string('text_color')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_templates');
    }
};
