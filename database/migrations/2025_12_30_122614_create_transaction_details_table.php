<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transaction_details', function (Blueprint $col) {
            $col->id();
            $col->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $col->foreignId('product_id')->constrained()->onDelete('cascade');
            $col->string('name');
            $col->decimal('price', 15, 2);
            $col->integer('quantity');
            $col->decimal('subtotal', 15, 2);
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaction_details');
    }
}
