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
        Schema::create('treatment_tb', function(Blueprint $table){
            $table->increments('treatment_id');
            $table->integer('client_treatment_no');
            $table->date('date_visit');
            $table->string('type_visit');
            $table->string('diagnosis');
            $table->string('type_sti');
            $table->string('cervical');
            $table->string('urethral');
            $table->string('viganal');
            $table->string('wet');
            $table->string('tpha');
            $table->string('treated');
            $table->string('counseled');
            $table->string('referred');
            $table->date('next_date_visit');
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
