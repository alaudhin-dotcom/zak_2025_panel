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
        Schema::create('event_marketing_campaign_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->string('campaign_name')->nullable();
            $table->string('campaign_description')->nullable();
            $table->integer('type')->comment('1-SMS,2-Email,3-WhatsApp')->nullable();
            $table->string('sms_sender_id')->nullable();
            $table->text('sms_body')->nullable();
            $table->string('from_email')->nullable();
            $table->string('from_name')->nullable();
            $table->string('cc_email')->nullable();
            $table->string('cc_name')->nullable();
            $table->text('email_header_banner')->nullable();
            $table->text('email_footer_image')->nullable();
            $table->text('email_subject')->nullable();
            $table->longText('email_body')->nullable();
            $table->longText('email_footer')->nullable();
            $table->text('email_custom_attachment_filename')->nullable();
            $table->text('email_custom_attachment')->nullable();
            $table->text('whatsapp_body')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_marketing_campaign_details');
    }
};
