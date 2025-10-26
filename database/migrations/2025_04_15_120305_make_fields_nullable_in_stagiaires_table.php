<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stagiaires', function (Blueprint $table) {
            $table->date('date_depart')->nullable()->change();
            $table->date('date_fin')->nullable()->change();
            $table->integer('annee')->nullable()->change();
            $table->boolean('admis')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('stagiaires', function (Blueprint $table) {
            $table->date('date_depart')->nullable(false)->change();
            $table->date('date_fin')->nullable(false)->change();
            $table->integer('annee')->nullable(false)->change();
            $table->boolean('admis')->nullable(false)->change();
        });
    }
};