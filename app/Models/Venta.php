<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'venta';
    protected $primaryKey = 'id_venta';
    public $timestamps = false; // Tu migración usa columna 'fecha' por defecto

    protected $fillable = [
        'id_cliente',
        'id_usuario',
        'id_pago',
        'fecha',
        'subtotal',
        'descuento',
        'iva',
        'iva_monto',
        'total',
        'estado',
        'tipo_venta',
        'listo_recoger',
        'aviso_recogida_en',
        'aviso_enviado_por',
        'aviso_leido_cliente',
        'entregado_en',
        'cancelado_en',
        'cancelado_por',
        'motivo_cancelacion',
        'cancelacion_leida_cliente',
    ];

    protected $casts = [
        'listo_recoger'             => 'boolean',
        'aviso_leido_cliente'       => 'boolean',
        'cancelacion_leida_cliente' => 'boolean',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente');
    }

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function empleadoAviso()
    {
        return $this->belongsTo(User::class, 'aviso_enviado_por');
    }

    public function empleadoCancelacion()
    {
        return $this->belongsTo(User::class, 'cancelado_por');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta', 'id_venta');
    }

    public function pago()
    {
        return $this->belongsTo(Pago::class, 'id_pago', 'id_pago');
    }
}