<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TCategorias extends Model
{
    // Nombre de la tabla y de su clave primaria
    protected $table = "TCategorias" ;
    protected $primaryKey = "_id" ;

    // Campos que se pueden guardar con create()
    protected $fillable = [
        "_nombre", "_descripcion"
    ];
}