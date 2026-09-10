<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->increments('id');
            $table->dateTime('date_purchased')->nullable();
            $table->string('name', 45)->nullable();
            $table->integer('year');
            $table->string('make', 25);
            $table->string('model', 25);
            $table->string('vin', 20)->nullable();
            $table->string('tag_number', 10)->nullable();
            $table->decimal('mileage', 8, 1)->nullable();
            $table->dateTime('last_update')->nullable();
            $table->integer('updated_by')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('school_id');
            $table->decimal('purchase_price', 8, 2)->nullable();
            $table->dateTime('date_sold')->nullable();
            $table->decimal('selling_price', 8, 2)->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
