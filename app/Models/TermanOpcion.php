<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermanOpcion extends Model
{
    use HasFactory;

    protected $table = 'terman_opciones'; // ← MUY IMPORTANTE

    protected $fillable = [
        'pregunta_id',
        'letra',
        'texto',
        'es_correcta',
    ];

    public function pregunta()
    {
        return $this->belongsTo(TermanPregunta::class, 'pregunta_id');
    }
}
