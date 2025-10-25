<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('additional_service_transaction', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laundry_transaction_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_type_id')->constrained()->onDelete('cascade');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('additional_service_transaction');
    }
};
