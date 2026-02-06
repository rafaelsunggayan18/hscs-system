<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id'); // FK to suppliers
            $table->date('date_added'); // set in controller as today’s date
            $table->string('barcode', 13); // frozen barcode (for display/reference)
            $table->string('product_barcode', 13); // FK to products.barcode
            $table->unsignedBigInteger('category_id'); // FK to categories
            $table->text('description')->nullable(); // auto load from product
            $table->date('expiry_date')->nullable(); // frozen if not applicable
            $table->decimal('cost_price', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->integer('quantity');
            $table->timestamps();

            // Foreign keys
            $table->foreign('supplier_id')
                  ->references('id')->on('suppliers')
                  ->onDelete('cascade');

            $table->foreign('product_barcode')
                  ->references('barcode')->on('products')
                  ->onDelete('cascade');

            $table->foreign('category_id')
                  ->references('id')->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
