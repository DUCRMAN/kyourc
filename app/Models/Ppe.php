<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ppe extends Model
{
   protected $table ="tbl_ppe";
   protected $primaryKey = 'id_ppe';

   protected $fillable = [ 
    'id_ppe',
    'nom_ppe',
    'prenom_ppe',
    ];
}
