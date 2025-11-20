<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;

//untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
//untuk buat bikin td pada table excel
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;



class UserExport implements FromCollection,WithHeadings,WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::orderBy('role', 'asc')->get();

    }

    // membuat isi th
    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'Role', 'Tanggal Bergabung'];

    }

    // mengesi td

    public function map($User): array
    {
        return [
           ++$this->key,
            $User->name,
            $User->email,
            $User->role,
            Carbon::parse($User->created_at)->format('d-m-Y')
        ];
    }
}
