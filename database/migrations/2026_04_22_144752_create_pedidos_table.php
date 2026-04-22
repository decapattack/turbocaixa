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
        Schema::dropIfExists('pedidos');
        
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->foreignId('usuario_id')->constrained('users');
            $table->enum('status', ['orcamento', 'pendente', 'aprovado', 'faturado', 'cancelado'])->default('orcamento');
            $table->dateTime('data_emissao')->useCurrent();
            $table->dateTime('data_entrega')->nullable();
            $table->decimal('valor_total', 15, 2)->default(0);
            $table->text('observacoes')->nullable();
            
            $table->index('status');
            $table->index('data_emissao');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
