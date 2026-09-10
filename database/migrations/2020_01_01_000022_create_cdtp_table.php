<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cdtp', function (Blueprint $table) {
            $table->increments('id');
            $table->dateTime('date');
            $table->string('type', 15)->nullable()->default('');
            $table->string('written_test', 15)->nullable();
            $table->string('certificate', 15)->nullable();
            $table->integer('instructor_id');
            $table->boolean('pass_fail')->default(true);
            $table->integer('score')->nullable()->default(0);
            $table->integer('student_id');
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cdtp');
    }
};
