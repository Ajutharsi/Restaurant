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
        Schema::create('_tbl_main_order', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->decimal('total', 8, 2); 
            $table->string('ReferenceNo');
            $table->boolean('order_type');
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
        Schema::dropIfExists('_tbl_main_order');
    }
};
