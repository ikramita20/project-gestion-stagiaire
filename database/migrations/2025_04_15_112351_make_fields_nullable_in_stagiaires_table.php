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
        Schema::table('stagiaires', function (Blueprint $table) {
            // Vérifie que les colonnes existent avant de les modifier
            if (Schema::hasColumn('stagiaires', 'annee')) {
                $table->integer('annee')->nullable()->change();
            }

            if (Schema::hasColumn('stagiaires', 'date_depart')) {
                $table->date('date_depart')->nullable()->change();
            }

            if (Schema::hasColumn('stagiaires', 'date_fin')) {
                $table->date('date_fin')->nullable()->change();
            }

            if (Schema::hasColumn('stagiaires', 'note_deplome')) {
                $table->decimal('note_deplome', 5, 2)->nullable()->change();
            }

            if (Schema::hasColumn('stagiaires', 'statut')) {
                $table->string('statut')->nullable()->default('non admis')->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('stagiaires', function (Blueprint $table) {
            if (Schema::hasColumn('stagiaires', 'annee')) {
                $table->integer('annee')->nullable(false)->change();
            }

            if (Schema::hasColumn('stagiaires', 'date_depart')) {
                $table->date('date_depart')->nullable(false)->change();
            }

            if (Schema::hasColumn('stagiaires', 'date_fin')) {
                $table->date('date_fin')->nullable(false)->change();
            }

            if (Schema::hasColumn('stagiaires', 'note_deplome')) {
                $table->decimal('note_deplome', 5, 2)->nullable(false)->change();
            }

            if (Schema::hasColumn('stagiaires', 'statut')) {
                $table->string('statut')->nullable(false)->default(null)->change();
            }
        });
    }

};
