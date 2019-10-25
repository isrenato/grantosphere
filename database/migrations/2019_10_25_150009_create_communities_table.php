<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommunitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('communities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('region_id')->unsigned()->nullable();
            $table->string('title', 64);
            $table->string('email', 64);
            $table->string('head_full_name', 64);
            $table->string('logo')->nullable();
            $table->string('password')->nullable();
            $table->char('phone', 16)->nullable()->default(null);
            $table->boolean('active')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->unique('title');
            $table->unique('email');
            $table->foreign('region_id')
                ->references('id')
                ->on('regions')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('communities');
    }
}
