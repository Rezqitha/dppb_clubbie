<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('meeting_notes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('event_id')->nullable();
        $table->string('meeting_title');
        $table->date('meeting_date');
        $table->text('summary')->nullable();
        $table->timestamps();
    });
}
};
