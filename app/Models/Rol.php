<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    protected $table = 'rol';
    protected $primaryKey = 'idrol';
    public $timestamps = false; // Si no usas timestamps

    protected $fillable = [
        'descripcion'
    ];


      public function User()
    {
        return $this->hasMany(User::class, 'rol_id', 'rol');
    }
        public function users()
    {
        return $this->hasMany(User::class, 'rol_id', 'idrol');
    }
}