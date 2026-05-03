<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 6)->unique();
            $table->string('name');
            $table->unsignedTinyInteger('amlo')->default(0);
            $table->unsignedTinyInteger('exceed')->default(0);
            $table->unsignedTinyInteger('good')->default(0);
            $table->unsignedTinyInteger('below')->default(0);
            $table->unsignedTinyInteger('str_alert')->default(0);
            $table->unsignedTinyInteger('pep')->default(0);
            $table->unsignedTinyInteger('bad_data')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayahs');
    }
};
