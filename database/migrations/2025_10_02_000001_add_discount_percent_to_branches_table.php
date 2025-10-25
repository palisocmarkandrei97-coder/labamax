<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('branches', function (Blueprint $table) {
            $table->unsignedTinyInteger('discount_percent')->default(0)->after('discount_enabled');
        });
    }
    public function down() {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn('discount_percent');
        });
    }
};
