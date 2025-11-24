<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materias';
    protected $primaryKey = 'id';

    public $timestamps = false;


    public function nota () { return $this->hasMany(Nota::class, 'materia_id'); }
    
}
