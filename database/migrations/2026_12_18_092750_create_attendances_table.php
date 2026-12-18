<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('event_id')->nullable();
        $table->string('member_name');
        $table->date('attendance_date');
        $table->enum('status', ['Hadir', 'Izin', 'Alpa'])->default('Hadir');
        $table->timestamps();
    });
}
};
