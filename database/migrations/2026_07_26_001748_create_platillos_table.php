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
        Schema::create('platillos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nombre');
            $table->text('descripcion');
            $table->decimal('precio',8,2);
            $table->string('imagen')->nullable();
            $table->integer('stock')->default(0);
            $table->boolean('destacado')->default(false);
            $table->enum('estado',['disponible','vendido'])
                ->default('disponible');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platillos');
    }
};
