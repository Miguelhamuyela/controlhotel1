<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInspectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();

            $table->string('serviceHeath');
            $table->string('firedepartment');
            $table->string('tcaAdminMi');
            $table->string('classification');
            $table->string('represent');
            $table->string('investment');
            $table->string('workforce');
            $table->string('masculine');
            $table->string('feminine');
            $table->string('obs');

            $table->softDeletes();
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
        Schema::dropIfExists('inspections');
    }
}
