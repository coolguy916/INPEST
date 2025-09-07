<?php

namespace App\Exports;

use App\Models\Event\Inshow\PesertaInvisday;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;

class InvisdayExport implements FromQuery
{
    use Exportable;
    public function query()
    {
        return PesertaInvisday::query();
    }
}
