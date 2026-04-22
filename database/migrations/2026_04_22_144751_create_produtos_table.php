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
        Schema::dropIfExists('produtos');
        
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->onDelete('set null');
            $table->string('unidade')->default('UN');
            $table->decimal('preco_custo', 15, 2)->default(0);
            $table->decimal('preco_venda', 15, 2)->default(0);
            $table->decimal('estoque_atual', 15, 4)->default(0);
            $table->decimal('estoque_minimo', 15, 4)->default(0);
            $table->string('imagem')->nullable();
            $table->boolean('ativo')->default(true);
            
            $table->index('nome');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
