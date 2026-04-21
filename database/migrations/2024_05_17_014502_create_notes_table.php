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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('nomPrenom');
            $table->string('evaluation');
            $table->string('dictee');
            $table->string('redaction');
            $table->string('calculMental');
            $table->string('probleme');
            $table->string('edusivip');
            $table->string('histogeo');
            $table->string('ecm');
            $table->boolean('etatNote')->default(1);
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
        Schema::dropIfExists('notes');
    }
};
