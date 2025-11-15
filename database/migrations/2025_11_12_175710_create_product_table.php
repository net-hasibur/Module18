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
            $table->id();                                         // id: Integer, Primary Key
            $table->string('product_id')->unique();        // product_id: String, Required, Unique
            $table->string('name');                        // name: String, Required
            $table->text('description')->nullable();       // description: Text, Optional
            $table->decimal('price', 10, 2);             // price: Decimal, Required
            $table->integer('stock')->nullable();          // stock: Integer, Optional
            $table->string('image');                       // image: String, Required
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
