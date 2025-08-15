<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('suppliers_id')->unsigned();
            $table->string('name', 255);
            $table->string('images', 255)->nullable();
            $table->smallInteger('stock')->unsigned()->default();
            $table->string('unit', 255);
            $table->double('price', 16, 2)->default(0);
            $table->double('discount', 16 ,2)->default(0);
            $table->longText('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
