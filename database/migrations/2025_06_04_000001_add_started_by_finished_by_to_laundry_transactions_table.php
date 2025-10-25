<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->foreignId('started_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->foreignId('finished_by')->nullable()->after('started_by')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('laundry_transactions', function (Blueprint $table) {
            $table->dropForeign(['started_by']);
            $table->dropColumn('started_by');
            $table->dropForeign(['finished_by']);
            $table->dropColumn('finished_by');
        });
    }
};
