<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;

//untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
//untuk buat bikin td pada table excel
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;



class MovieExport implements FromCollection,WithHeadings,WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Movie::all();

    }

    // membuat isi th
    public function headings(): array
    {
        return ['No', 'Judul', 'Durasi', 'Genre', 'Sutradara', 'Usia minimal', 'Poster', 'Sinopsis', 'Status'];

    }

    // mengesi td

    public function map($movie): array
    {
        return [
            ++$this->key,
            $movie->title,
            Carbon::parse($movie->duration)->format("H") . "Jam" . Carbon::parse
            ($movie->duration)->format("i") . "Menit",
            $movie->genre,
            $movie->director,
            $movie->age_rating . "+",
            //poster berupa  url public :: asset()
            asset('strotage') . "/" . $movie->poster,
            $movie->description,
            //jika ectived == 1 memunculkan aktif, tidak non-aktifl
            $movie->actived == 1 ? 'Aktif' : 'Non-aktif'

        ];
    }
}
