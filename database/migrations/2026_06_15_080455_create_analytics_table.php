<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('analytics', function (Blueprint $table) {

            $table->id();

            $table->string('facility_name');

            $table->float('efficiency_rate');

            $table->string('waste_output');

            $table->string('energy_usage');

            $table->float('ai_confidence');

            $table->string('status');

            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('analytics');
    }
};