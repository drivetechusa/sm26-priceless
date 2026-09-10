<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->increments('id');
            $table->string('firstname', 45)->nullable();
            $table->string('middlename', 45)->nullable();
            $table->string('lastname', 45)->nullable();
            $table->string('namesuffix', 5)->nullable();
            $table->string('street', 45)->nullable();
            $table->string('street1', 45)->nullable();
            $table->integer('zip_id')->nullable();
            $table->bigInteger('phone')->nullable();
            $table->string('phone_ext', 10)->nullable();
            $table->bigInteger('secondary_phone')->nullable();
            $table->string('secondary_ext', 10)->nullable();
            $table->string('email', 45)->nullable();
            $table->dateTime('dob')->nullable();
            $table->bigInteger('ssn')->nullable();
            $table->dateTime('hire_date')->nullable();
            $table->dateTime('term_date')->nullable();
            $table->string('dl_license', 45)->nullable();
            $table->dateTime('dl_expire')->nullable();
            $table->string('inst_license', 45)->nullable();
            $table->integer('school_id')->nullable();
            $table->string('user_level', 20)->nullable()->default('Instructor');
            $table->boolean('active');
            $table->string('cdtp_instructor_number', 15)->nullable();
            $table->string('username', 20)->nullable();
            $table->string('password', 60)->nullable();
            $table->string('pw_salt', 40)->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->rememberToken();
            $table->integer('scheduler_id')->nullable();
            $table->integer('sched_instructor_id')->nullable();
            $table->integer('vehicle_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
