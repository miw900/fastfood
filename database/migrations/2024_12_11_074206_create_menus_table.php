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
        Schema::create('menus', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('name'); // Nama makanan
            $table->text('description')->nullable(); // Deskripsi makanan
            $table->decimal('price', 10, 2); // Harga makanan
            $table->string('category'); // Kategori (contoh: Minuman, Makanan, Snack)
            $table->string('image')->nullable(); 
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
