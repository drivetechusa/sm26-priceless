<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->increments('id');
            $table->dateTime('date');
            $table->integer('employee_id');
            $table->integer('classroom_id');
            $table->boolean('full')->default(false);
            $table->string('class_type', 25);
            $table->boolean('cancelled')->default(false);
            $table->string('add_info')->nullable();
            $table->decimal('sale_price', 6, 2)->nullable()->default(0);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->string('title')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
