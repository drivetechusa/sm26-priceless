<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vehicle_id');
            $table->integer('maintenancetype_id');
            $table->decimal('mileage', 7, 1)->nullable();
            $table->string('description')->nullable();
            $table->integer('employee_id');
            $table->decimal('cost', 6, 2);
            $table->dateTime('last_update')->nullable();
            $table->integer('updated_by')->nullable();
            $table->dateTime('date')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance');
    }
};
