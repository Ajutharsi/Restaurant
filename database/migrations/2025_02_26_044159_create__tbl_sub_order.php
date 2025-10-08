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
        Schema::create('_tbl_sub_order', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('MOrderId');
            $table->unsignedBigInteger('ItemId');
            $table->integer('Quantity');
            $table->decimal('SubTotal', 8, 2);
            $table->timestamps();


            
            $table->foreign('MOrderId')
            ->references('id') 
            ->on('_tbl_main_order') 
            ->onDelete('cascade');

            $table->foreign('ItemId')
            ->references('id') 
            ->on('_tbl_t_item') 
            ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('_tbl_sub_order');
    }
};
