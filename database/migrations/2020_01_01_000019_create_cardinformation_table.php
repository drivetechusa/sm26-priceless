<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cardinformation', function (Blueprint $table) {
            $table->increments('id');
            $table->string('cardholder_name', 100);
            $table->string('street', 45);
            $table->string('street1', 45);
            $table->integer('zip_id');
            $table->string('cvv', 4);
            $table->string('exp_date', 6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cardinformation');
    }
};
