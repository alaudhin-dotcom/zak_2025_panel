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
        Schema::table('event_marketing_campaign_details', function (Blueprint $table) {
            $table->string('recipient_ticket_ids')->after('type')->nullable();
            $table->string('receipient_status_type')->after('recipient_ticket_ids')->nullable();
            $table->string('delivery_schedule_type')->after('receipient_status_type')->nullable();
            $table->dateTime('delivery_date_time')->after('delivery_schedule_type')->nullable();
            $table->string('status')->after('delivery_date_time')->nullable();
            $table->string('calendar_code')->after('email_footer_image')->nullable();
            $table->string('share_url')->after('calendar_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_marketing_campaign_details', function (Blueprint $table) {
            //
        });
    }
};
