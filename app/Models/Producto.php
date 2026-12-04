<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre', 'descripcion', 'precio', 'iva', 'stock',
        'stock_minimo', 'imagen', 'categoria_id', 'genero',
        'talla', 'colores', 'vendedor_id', 'activo',
    ];

    // Relación: Un producto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación: Un producto puede tener promociones
    public function promociones()
    {
        return $this->hasMany(Promocion::class, 'producto_id');
    }

    /**
     * Devuelve la URL pública de la imagen del producto buscando primero en storage y luego en images,
     * o null si no tiene archivo disponible.
     */
    public function imagenUrlOpcional(): ?string
    {
        if (! $this->imagen) {
            return null;
        }

        if (str_starts_with($this->imagen, 'http://') || str_starts_with($this->imagen, 'https://')) {
            return $this->imagen;
        }

        if (file_exists(public_path('storage/' . $this->imagen))) {
            return asset('storage/' . $this->imagen);
        }

        if (file_exists(public_path('images/' . $this->imagen))) {
            return asset('images/' . $this->imagen);
        }

        return null;
    }

    /**
     * Devuelve la URL pública de la imagen del producto o una imagen de respaldo.
     */
    public function getImagenUrlAttribute(): string
    {
        return $this->imagenUrlOpcional() ?? asset('images/cablehdmi.png');
    }
}