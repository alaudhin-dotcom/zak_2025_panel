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
        Schema::table('ticket_templates', function (Blueprint $table) {
            $table->text('ack_whatsapp_content')->nullable()->after('ack_email_footer');
            $table->text('con_whatsapp_content')->nullable()->after('con_email_footer');
            $table->text('reg_whatsapp_content')->nullable()->after('reg_email_footer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_templates', function (Blueprint $table) {
            //
        });
    }
};
