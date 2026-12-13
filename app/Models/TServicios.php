<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TServicios extends Model
{
    // Nombre de la tabla y de su clave primaria
    protected $table = "TServicios" ;
    protected $primaryKey = "_id" ;

    // Campos que se pueden guardar con create()
    protected $fillable = [
        "_idPrestador", "_idCategoria", "_titulo", "_descripcion", "_precio"
    ];
}