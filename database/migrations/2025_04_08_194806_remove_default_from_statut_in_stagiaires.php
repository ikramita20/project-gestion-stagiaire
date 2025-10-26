<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class RemoveDefaultFromStatutInStagiaires extends Migration
{
    public function up()
    {
        // Solution pour MySQL
        DB::statement("ALTER TABLE stagiaires MODIFY statut VARCHAR(20) NOT NULL COMMENT '(DC2Type:string)'");
        
        // Ou solution générique (si vous utilisez plusieurs systèmes de base de données)
        /*
        Schema::table('stagiaires', function (Blueprint $table) {
            $table->string('statut', 20)->nullable(false)->default(null)->change();
        });
        */
    }

    public function down()
    {
        // Pour le rollback, remettre la valeur par défaut
        DB::statement("ALTER TABLE stagiaires MODIFY statut VARCHAR(20) NOT NULL DEFAULT 'non admis' COMMENT '(DC2Type:string)'");
        
        // Ou version générique
        /*
        Schema::table('stagiaires', function (Blueprint $table) {
            $table->string('statut', 20)->default('non admis')->change();
        });
        */
    }
}