<?php

namespace App\Imports;

use App\Models\HSCode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class HsCodesImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new HSCode([
            'hs_code'     => $row['hs_code'],       // column header 'hs_code'
            'description' => $row['description'],   // column header 'description'
        ]);
    }
}