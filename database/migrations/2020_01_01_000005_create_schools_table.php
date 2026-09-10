<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 45);
            $table->string('street', 45)->nullable();
            $table->string('street1', 45)->nullable();
            $table->integer('zip_id')->nullable();
            $table->bigInteger('phone')->nullable();
            $table->bigInteger('fax')->nullable();
            $table->string('m_id', 25)->nullable();
            $table->string('m_key', 25)->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
