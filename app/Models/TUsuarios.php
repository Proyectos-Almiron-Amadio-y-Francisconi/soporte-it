<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TUsuarios extends Model
{
    // Nombre de la tabla y de su clave primaria
    protected $table = "TUsuarios" ;
    protected $primaryKey = "_id" ;

    // Campos que se pueden guardar con create()
    protected $fillable = [
        "_nombre", "_email", "_clave"
    ];
}