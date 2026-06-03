<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('spacecrafts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Название аппарата (напр. Voyager 1)
            $table->string('mission_type'); // Тип миссии (напр. Зонд)
            $table->string('destination'); // Пункт назначения (напр. Межзвездное пространство)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spacecrafts');
    }
};