<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TContrataciones extends Model
{
    // Nombre de la tabla y de su clave primaria
    protected $table = "TContrataciones" ;
    protected $primaryKey = "_id" ;

    // Campos que se pueden guardar con create()
    protected $fillable = [
        "_idServicio", "_idCliente", "_estado", "_mensaje"
    ];
}