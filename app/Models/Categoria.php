<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Indicamos el nombre exacto de la tabla en español
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'descripcion', 'imagen', 'estado'];

    // Relación: Una categoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }

    /**
     * Devuelve la URL pública de la imagen de la categoría buscando en storage o images.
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
}