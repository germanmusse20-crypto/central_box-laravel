<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    use HasFactory;

    protected $table = 'promociones';

    protected $fillable = [
        'producto_id', 'nombre', 'descripcion', 'descuento',
        'fecha_inicio', 'fecha_fin', 'estado', 'activa', 'solicitado_por',
    ];

    protected $casts = [
        'activa' => 'boolean',
    ];

    // Relación: La promoción pertenece a un producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Relación: Usuario vendedor que solicitó la promoción
    public function solicitante()
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }
}