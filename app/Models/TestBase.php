<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestBase extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['ID_Test', 'ID_Pregunta'];

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'ID_Pregunta', 'ID');
    }
}
