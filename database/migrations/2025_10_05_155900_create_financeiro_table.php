<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financeiro', function (Blueprint $table) {
            $table->id('id_registro');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('ano');
            $table->enum('mes', [
                'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
                'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
            ]);
            $table->decimal('dizimo', 10, 2)->default(0);
            $table->decimal('oferta', 10, 2)->default(0);
            $table->decimal('agua', 10, 2)->default(0);
            $table->decimal('luz', 10, 2)->default(0);
            $table->decimal('internet', 10, 2)->default(0);
            $table->decimal('outras_despesas', 10, 2)->default(0);
            $table->decimal('outros_ganhos', 10, 2)->default(0);
            $table->decimal('eventos_lucro', 10, 2)->default(0);
            $table->decimal('eventos_gastos', 10, 2)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'ano', 'mes']); // evita duplicar o mesmo mês para o mesmo usuário
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financeiro');
    }
};
