<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsencesTable extends Migration
{
    public function up()
{
    Schema::create('absences', function (Blueprint $table) {
        $table->id();
        $table->foreignId('stagiaire_id')->constrained()->onDelete('cascade');
        $table->date('date');
        $table->boolean('justified')->default(false);
        $table->string('reason')->nullable();
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('absences');
    }
}