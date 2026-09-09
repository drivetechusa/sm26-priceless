<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->decimal('evaluation_price', 6, 2)->nullable();
            $table->decimal('instructor_course_price', 6, 2)->nullable();
            $table->decimal('hand_controls_price', 6, 2)->nullable();
            $table->decimal('insurance_price', 6, 2)->nullable();
        });

        Schema::table('maintenance', function (Blueprint $table) {
            $table->string('vendor')->nullable();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->integer('last_four')->nullable();
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->boolean('active')->default(true)->nullable();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('type', 50)->nullable()->change();
            $table->string('gender', 20)->nullable()->change();
            $table->string('neighborhood', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropColumn(['evaluation_price', 'instructor_course_price', 'hand_controls_price', 'insurance_price']);
        });

        Schema::table('maintenance', function (Blueprint $table) {
            $table->dropColumn('vendor');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('last_four');
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('active');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('type', 25)->nullable()->change();
            $table->string('gender', 15)->nullable()->change();
            $table->string('neighborhood', 150)->nullable()->change();
        });
    }
};
