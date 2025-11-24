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
        Schema::table('treatment_tb', function (Blueprint $table) {
            $table->string('syphilis')->nullable(false);
            $table->string('hiv')->nullable(false);
            $table->string('aids')->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('treatment_tb', function (Blueprint $table) {
            $table->dropColumn(['syphilis', 'hiv', 'aids']);
        });
    }
};
