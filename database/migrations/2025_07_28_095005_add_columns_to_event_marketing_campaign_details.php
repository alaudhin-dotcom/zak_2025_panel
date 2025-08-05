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
            $table->tinyInteger('add_pass_attachment')->after('email_footer')->default(0);
            $table->tinyInteger('add_custom_attachment')->after('add_pass_attachment')->default(0);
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
