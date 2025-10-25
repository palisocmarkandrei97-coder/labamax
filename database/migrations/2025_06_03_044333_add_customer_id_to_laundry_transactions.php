<?php

// database/migrations/YYYY_MM_DD_HHMMSS_add_customer_id_to_laundry_transactions.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('service_type_id')->constrained()->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }
};