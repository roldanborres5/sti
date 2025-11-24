<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patient_tb', function ( Blueprint $table){
            $table->increments('patient_id');
            $table->integer('client_no')->unique();
            $table->string('client_grp');
            $table->string('place_origin');
            $table->date('date_reg');
            $table->string('surname');
            $table->string('firstname');
            $table->string('initial');
            $table->string('suffix');
            $table->date('birthdate');
            $table->integer('age');
            $table->string('gender');
            $table->string('civilstats');
            $table->string('municipality');
            $table->string('city');
            $table->string('barangay');
            $table->string('street');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patient');
    }
};
