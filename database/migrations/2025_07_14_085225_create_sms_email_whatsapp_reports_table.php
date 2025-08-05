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
        Schema::create('sms_email_whatsapp_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('form_data_id');
            $table->foreign('form_data_id')->references('id')->on('form_data')->onDelete('cascade');
            $table->integer('notification_type')->comment('1-Acknowledgment,2-Confirmation,3-Reject,4-Marketing')->nullable();
            $table->integer('channel')->comment('1-SMS,2-Email,3-WhatsApp')->nullable();
            $table->string('api')->nullable();
            $table->string('message_id')->nullable();
            $table->string('message_status')->nullable();
            $table->string('to_source')->nullable();
            $table->text('info')->nullable();
            $table->string('open_count')->nullable();
            $table->string('click_count')->nullable();
            $table->integer('cron_run_times')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_email_whatsapp_reports');
    }
};
