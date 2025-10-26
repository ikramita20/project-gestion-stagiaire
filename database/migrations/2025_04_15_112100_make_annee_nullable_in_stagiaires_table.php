<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
{
    Schema::table('stagiaires', function (Blueprint $table) {
        $table->integer('annee')->nullable()->change();
        $table->date('date_depart')->nullable()->change();
        $table->date('date_fin')->nullable()->change();
        $table->decimal('note_deplome', 5, 2)->nullable()->change();
    });
}

public function down()
{
    Schema::table('stagiaires', function (Blueprint $table) {
        $table->integer('annee')->nullable(false)->change();
        $table->date('date_depart')->nullable(false)->change();
        $table->date('date_fin')->nullable(false)->change();
        $table->decimal('note_deplome', 5, 2)->nullable(false)->change();
    });
}
};
