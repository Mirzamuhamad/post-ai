<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKitchenStatusToTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('kitchen_status')->default('baru')->after('status');
            $table->string('customer_name')->nullable()->after('kitchen_status');
            $table->string('table_number')->nullable()->after('customer_name');
            $table->string('order_type')->default('dine-in')->after('table_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['kitchen_status', 'customer_name', 'table_number', 'order_type']);
        });
    }
}
