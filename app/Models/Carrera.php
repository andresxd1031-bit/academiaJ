<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $table = 'carreras';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function materiales()
    {
        return $this->hasMany(Material::class, 'carrera_id');
    }

    public function usuarios()
    {
        return $this->hasMany(User::class, 'carrera_id');
    }
}
