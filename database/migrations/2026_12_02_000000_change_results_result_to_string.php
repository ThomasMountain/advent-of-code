<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Answers are not always integers (e.g. 'TODO' or text answers), so store them as text.
     */
    public function up(): void
    {
        Schema::table('results', function (Blueprint $table) {
            $table->string('result')->change();
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            $table->integer('result')->change();
        });
    }
};
