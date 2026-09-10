<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('stu_web_id')->nullable();
            $table->integer('school_id')->default(1);
            $table->string('firstname', 45);
            $table->string('middlename', 45)->nullable();
            $table->string('lastname', 45);
            $table->string('suffix', 5)->nullable();
            $table->string('street', 45)->nullable();
            $table->string('street1', 45)->nullable();
            $table->integer('zip_id')->nullable()->default(99999);
            $table->bigInteger('phone')->nullable();
            $table->string('phone_ext', 10)->nullable();
            $table->bigInteger('secondary_phone')->nullable();
            $table->string('secondary_ext', 10)->nullable();
            $table->string('email', 45)->nullable();
            $table->dateTime('dob')->nullable();
            $table->dateTime('date_started')->nullable();
            $table->dateTime('date_completed')->nullable();
            $table->string('permit_number', 45)->nullable();
            $table->dateTime('issue_date')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->integer('created_by')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('class_id')->nullable();
            $table->string('status', 45)->nullable();
            $table->string('type', 25)->nullable();
            $table->integer('zone_id')->nullable();
            $table->boolean('home_pickup')->nullable();
            $table->integer('ssn')->nullable();
            $table->string('username', 50)->nullable();
            $table->decimal('drive_time_purchased', 4, 1)->nullable();
            $table->decimal('drive_time_completed', 4, 1)->nullable();
            $table->dateTime('4pt_form_sent')->nullable();
            $table->boolean('reg_form')->default(false);
            $table->boolean('contract')->default(false);
            $table->decimal('balance', 6, 2)->nullable();
            $table->string('high_school', 100)->nullable();
            $table->string('email_student', 45)->nullable();
            $table->string('parent_name', 180)->nullable();
            $table->string('parent_name_alternate', 180)->nullable();
            $table->bigInteger('student_phone')->nullable();
            $table->integer('instructor_id')->nullable();
            $table->string('gender', 15)->nullable();
            $table->string('goes_by', 50)->nullable();
            $table->string('neighborhood', 150)->nullable();
            $table->string('parent_email_alternate', 100)->nullable();
            $table->unsignedBigInteger('pickup_location_id')->nullable();
            $table->string('guardian_2_email', 100)->nullable();
            $table->longText('signature_image')->nullable();
            $table->string('printed_signature')->nullable();
            $table->date('renewal_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
