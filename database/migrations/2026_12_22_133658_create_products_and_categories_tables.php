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
        Schema::create('categories', function (Blueprint $table) {
            $table->id('categoryid');
            $table->string('categoryname')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id('productid');
            $table->string('productname')->unique();
            $table->decimal('price', 20, 2);
            $table->integer('quantity');
            $table->decimal('amount', 20, 2);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('catid')->nullable();
            $table->timestamps();

            $table->foreign('catid')
                ->references('categoryid')
                ->on('categories')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
