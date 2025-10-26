<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixStatutColumnProblem extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE stagiaires 
            CHANGE COLUMN statut statut VARCHAR(20) NOT NULL DEFAULT 'non admis'
        ");
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE stagiaires 
            CHANGE COLUMN statut statut VARCHAR(20) NOT NULL
        ");
    }
}