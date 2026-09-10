<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenancetypes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 45)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenancetypes');
    }
};
