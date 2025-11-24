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
        Schema::table('patient_tb', function (Blueprint $table) {
            $table->string('initial')->nullable()->change();
            $table->string('suffix')->nullable()->change();
            $table->string('municipality')->nullable()->change();
            $table->string('street')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('patient_tb', function (Blueprint $table) {
            $table->string('initial')->nullable(false)->change();
            $table->string('suffix')->nullable(false)->change();
            $table->string('municipality')->nullable(false)->change();
            $table->string('street')->nullable(false)->change();
        });
    }
};
