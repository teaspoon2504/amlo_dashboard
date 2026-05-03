<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('kategori', 2);
            $table->string('periode');
            $table->string('tag', 20);
            $table->string('source');
            $table->text('target');
            $table->string('due_label');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('status', 20)->default('pending');
            $table->text('keterangan')->nullable();
            $table->text('feedback')->nullable();
            $table->text('kanpus_feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
