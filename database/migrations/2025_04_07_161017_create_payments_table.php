<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('stagiaire_id')->constrained()->onDelete('cascade');
        $table->date('date');
        $table->decimal('amount', 8, 2);
        $table->string('method');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}