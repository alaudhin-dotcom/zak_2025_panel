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
        Schema::create('event_unique_email_stats', function (Blueprint $table) {
            $table->id();
            $table->string('event_id')->nullable();
            $table->string('campaign_id')->nullable();
            $table->string('email')->nullable();
            $table->string('open_c')->default(0);
            $table->string('click_c')->default(0);
            $table->string('bounce_c')->default(0);
            $table->string('unopen_c')->default(0);
            $table->string('unsubscribe_c')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_unique_email_stats');
    }
};
