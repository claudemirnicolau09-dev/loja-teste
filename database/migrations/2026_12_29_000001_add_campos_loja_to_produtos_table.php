<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->text('descricao')->nullable();
            $table->string('beneficio')->nullable();
            $table->string('imagem')->nullable();
            $table->string('link_checkout')->nullable();
            $table->string('destaque')->nullable();
            $table->boolean('ativo')->default(true);
            $table->integer('ordem')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn(['descricao', 'beneficio', 'imagem', 'link_checkout', 'destaque', 'ativo', 'ordem']);
        });
    }
};
