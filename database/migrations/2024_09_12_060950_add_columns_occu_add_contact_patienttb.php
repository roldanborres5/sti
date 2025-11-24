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
            $table->string('occupation')->nullable();
            $table->bigInteger('contact_num')->nullable();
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
            $table->dropColumn(['occupation', 'res_address', 'contact_num']);
        });
    }
};
