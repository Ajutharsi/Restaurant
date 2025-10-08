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
        Schema::create('_tbl_t_item', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mainId');
            $table->string('name');       
            $table->string('image')->nullable();
            $table->timestamps();



            $table->foreign('mainId') // Column name in this table
            ->references('id') // Column in the referenced table
            ->on('_tbl_m_item') // Referenced table
            ->onDelete('cascade'); // Optional: Cascade on delete
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('_tbl_t_item');
    }
};
