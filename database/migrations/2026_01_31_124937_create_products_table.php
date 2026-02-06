<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->string('barcode')->primary(); // 👈 primary key
            $table->string('name', 150);
            $table->unsignedBigInteger('category_id'); // foreign key to categories
            $table->text('description')->nullable();
            $table->boolean('has_expiration')->default(false); // true = with expiration
            $table->timestamps();

            $table->foreign('category_id')
                  ->references('id')->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};