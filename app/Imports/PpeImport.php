<?php

namespace App\Imports;

use App\Models\Ppe;
use Maatwebsite\Excel\Concerns\ToModel;

class PpeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Ppe([
           'nom_ppe' => $row[0],
           'prenom_ppe' => $row[1],           
        ]);
    }
}
