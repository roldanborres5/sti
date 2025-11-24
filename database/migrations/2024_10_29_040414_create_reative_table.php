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
        Schema::create('reactive_tb', function (Blueprint $table) {
            $table->increments('reactive_id');
            $table->integer('reactive');
            $table->integer('age');
            $table->string('gender');
            $table->string('address');
            $table->string('remarks');
            $table->date('reactive_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reactive_tb');
    }
};