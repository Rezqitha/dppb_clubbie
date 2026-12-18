<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('event_id')->nullable();
        $table->string('title');
        $table->string('assignee_name');
        $table->date('due_date')->nullable();
        $table->enum('status', ['Belum', 'Proses', 'Selesai'])->default('Belum');
        $table->timestamps();
    });
}
};
