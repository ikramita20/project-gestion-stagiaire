<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveAdmisColumnFromStagiairesTable extends Migration
{
    public function up()
    {
        Schema::table('stagiaires', function (Blueprint $table) {
            if (Schema::hasColumn('stagiaires', 'admis')) {
                $table->dropColumn('admis');
            }
        });
    }

    public function down()
    {
        Schema::table('stagiaires', function (Blueprint $table) {
            $table->boolean('admis')->default(false);
        });
    }
}