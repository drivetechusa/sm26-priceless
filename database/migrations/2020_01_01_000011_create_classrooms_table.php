<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('school_id')->default(4);
            $table->string('name', 45);
            $table->string('street', 45)->nullable();
            $table->string('street1', 45)->nullable();
            $table->integer('zip_id')->nullable();
            $table->text('directions')->nullable();
            $table->boolean('active')->default(false);
            $table->decimal('teen_price', 6, 2)->nullable();
            $table->decimal('ext_price', 6, 2)->nullable();
            $table->decimal('adv_price', 6, 2)->nullable();
            $table->decimal('lxl_price', 6, 2)->nullable();
            $table->decimal('point_price', 6, 2)->nullable();
            $table->decimal('latecancelfee', 6, 2)->nullable();
            $table->decimal('dmvfee', 6, 2)->nullable();
            $table->decimal('noshowfee', 6, 2)->nullable();
            $table->decimal('registrationfee', 6, 2)->nullable();
            $table->decimal('phone', 6, 2)->nullable();
            $table->integer('capacity')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->decimal('road_test_price', 6, 2)->nullable();
            $table->decimal('permit_test_price', 6, 2)->nullable();
            $table->decimal('lxl_discount_price', 6, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
