<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameAmountToBatchesInLaundryTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->renameColumn('amount', 'batches');
        });

        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->integer('batches')->unsigned()->change();
        });
    }

    public function down()
    {
        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->renameColumn('batches', 'amount');
        });

        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->decimal('amount', 8, 2)->change();
        });
    }
}