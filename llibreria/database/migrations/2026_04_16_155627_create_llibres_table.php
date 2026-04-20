<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    

    // MODIFICAT 
    public function up(): void
{
    Schema::create('llibres', function (Blueprint $table) {
        $table->id();
        $table->string('titol');
        $table->string('autor');
        $table->integer('any_publicacio')->nullable();
        $table->foreignId('categoria_id')->constrained('categories')->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('llibres');
    }
};
