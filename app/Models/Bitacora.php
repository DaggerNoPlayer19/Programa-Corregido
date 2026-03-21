<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'bitacora';
    public $timestamps = false;
    
    protected $fillable = [
        'usuario_id',
        'usuario_nombre',
        'accion',
        'created_at'
    ];
    
    protected $casts = [
        'created_at' => 'datetime'
    ];
    
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}