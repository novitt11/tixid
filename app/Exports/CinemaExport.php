<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;

//untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
//untuk buat bikin td pada table excel
use Maatwebsite\Excel\Concerns\WithMapping;



class CinemaExport implements FromCollection,WithHeadings,WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cinema::all();

    }

    // membuat isi th
    public function headings(): array
    {
        return ['No', 'Nama Bioskop', 'Lokasi'];

    }

    // mengesi td

    public function map($cinema): array
    {
        return [
            ++$this->key,
            $cinema->name,
            $cinema->location,
        ];
    }
}
