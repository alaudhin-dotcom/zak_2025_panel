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
            $table->text('reg_email_header_banner')->nullable();
            $table->text('reg_email_footer_image')->nullable();
            $table->text('reg_subject')->nullable();
            $table->longText('reg_email_body')->nullable();
            $table->longText('reg_email_footer')->nullable();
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
