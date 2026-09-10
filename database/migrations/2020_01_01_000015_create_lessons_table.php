<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('student_id')->nullable()->default(0)->index();
            $table->string('type', 50)->nullable();
            $table->integer('employee_id')->nullable();
            $table->string('sessionnotes')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('zone_id')->nullable();
            $table->integer('pulocation_id')->nullable();
            $table->boolean('complete')->default(false);
            $table->boolean('hide')->default(false);
            $table->dateTime('created_at');
            $table->integer('created_by')->default(80);
            $table->dateTime('updated_at');
            $table->integer('updated_by')->default(80);
            $table->integer('vehicle_id')->nullable();
            $table->decimal('begin_mileage', 10, 1)->nullable();
            $table->decimal('end_mileage', 10, 1)->nullable();
            $table->integer('lesson_number')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
