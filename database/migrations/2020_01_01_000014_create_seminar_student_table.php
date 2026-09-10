<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seminar_student', function (Blueprint $table) {
            $table->integer('student_id');
            $table->integer('seminar_id');
            $table->unsignedInteger('discount')->nullable();
            $table->string('level', 50)->nullable()->default('A Course');
            $table->primary(['student_id', 'seminar_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seminar_student');
    }
};
