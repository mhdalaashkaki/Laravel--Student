<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bayers', function (Blueprint $table) {
            $table->increments('id');
            $table->char('name');
            $table->text('adres');
            $table->text('email');
            $table->boolean('gender');
            $table->bigInteger('phone');
            $table->date('bdate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bayers');
    }
};
