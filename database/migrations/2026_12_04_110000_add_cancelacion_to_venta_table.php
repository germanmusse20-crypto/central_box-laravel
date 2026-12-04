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
            $table->dateTime('cancelado_en')->nullable()->after('entregado_en');
            $table->foreignId('cancelado_por')->nullable()->after('cancelado_en')->constrained('usuarios')->nullOnDelete();
            $table->text('motivo_cancelacion')->nullable()->after('cancelado_por');
            $table->boolean('cancelacion_leida_cliente')->default(false)->after('motivo_cancelacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('venta', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancelado_por');
            $table->dropColumn([
                'cancelado_en',
                'motivo_cancelacion',
                'cancelacion_leida_cliente',
            ]);
        });
    }
};
