<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tmms24TestProfesor extends Model
{
    protected $table = 'tmms24_test_profesor';
    
    protected $fillable = [
        'profesor_id',
        'test_asignado_id',
        'started_at',
        'finished_at'
    ];
    
    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }
}