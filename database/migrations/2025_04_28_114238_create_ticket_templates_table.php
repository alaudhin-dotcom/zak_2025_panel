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
        Schema::create('ticket_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->unsignedBigInteger('ticket_id');
            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            $table->text('ack_email_header_banner')->nullable();
            $table->text('ack_email_footer_image')->nullable();
            $table->text('ack_subject')->nullable();
            $table->longText('ack_email_body')->nullable();
            $table->longText('ack_email_footer')->nullable();
            $table->text('con_email_header_banner')->nullable();
            $table->text('con_email_footer_image')->nullable();
            $table->text('con_subject')->nullable();
            $table->longText('con_email_body')->nullable();
            $table->longText('con_email_footer')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_templates');
    }
};
