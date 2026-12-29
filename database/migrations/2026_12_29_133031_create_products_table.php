<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void{
    Schema::create('products', function (Blueprint $table) {
        $table->id();$table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->string('nom');
        $table->text('decription')->nullable();
        $table->string('photo')->nullable();
        $table->string('miniature')->nullable();
        $table->decimal('prix', 8, 2);
        $table->decimal('reduction')->nullable();
        $table->integer('stock')->default(0);
        $table->timestamps();
        });
    }

public function down(): void{
    Schema::dropIfExists('products');
    }
};