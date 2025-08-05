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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('event_id')->unsigned();
            $table->integer('status')->default(1)->comment('1->active,0->inactive');
            $table->string('ticket_name')->nullable();
            $table->integer('form_template_id')->nullable();
            $table->integer('ticket_category')->comment('1->visitor,2->exhibitor,3->vip,2->temp')->nullable();
            $table->integer('ticket_type')->comment('1->waitlist,2->free,3->paid')->nullable();
            $table->text('from_email')->nullable();
            $table->text('from_name')->nullable();
            $table->text('cc_email')->nullable();
            $table->text('cc_name')->nullable();
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->dateTime('timezone');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
