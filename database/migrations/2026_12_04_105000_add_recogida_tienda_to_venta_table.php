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
        Schema::table('venta', function (Blueprint $table) {
            $table->boolean('listo_recoger')->default(false)->after('tipo_venta');
            $table->dateTime('aviso_recogida_en')->nullable()->after('listo_recoger');
            $table->foreignId('aviso_enviado_por')->nullable()->after('aviso_recogida_en')->constrained('usuarios')->nullOnDelete();
            $table->boolean('aviso_leido_cliente')->default(false)->after('aviso_enviado_por');
            $table->dateTime('entregado_en')->nullable()->after('aviso_leido_cliente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('venta', function (Blueprint $table) {
            $table->dropConstrainedForeignId('aviso_enviado_por');
            $table->dropColumn([
                'listo_recoger',
                'aviso_recogida_en',
                'aviso_leido_cliente',
                'entregado_en',
            ]);
        });
    }
};
