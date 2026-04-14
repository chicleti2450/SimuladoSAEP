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
        Schema::create('bibliotecarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 30);
            $table->integer('CPF');
            $table->integer('CRB', 7);
            $table->string('email', 20);
            $table->string('senha', 11);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliotecarios');
    }
};
