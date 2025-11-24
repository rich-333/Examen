<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'nombre',
        'ci',
        'email'
    ];

    public $timestamps = false;

    public function nota() { return $this->hasMany(Nota::class, 'estudiante_id'); }

}
