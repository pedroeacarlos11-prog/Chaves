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
        Schema::table('funcionario', function (Blueprint $table) {
            $table->text('senha')->nullable();
            $table->string('cpf', 14)->nullable();
            $table->date('data_de_nascimento')->nullable();
            $table->foreignId('usuario')->nullable()->constrained('usuario')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionario', function (Blueprint $table) {
            $table->dropForeign(['usuario']);
            $table->dropColumn(['senha', 'cpf', 'data_de_nascimento', 'usuario']);
        });
    }
};
