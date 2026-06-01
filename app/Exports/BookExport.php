<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookExport implements FromArray, WithHeadings, ShouldAutoSize
{
   
    public function array(): array
    {
        return Book::getDataBooks();
    }

    public function headings(): array
    {
        return [
            'Judul',
            'Penulis',
            'Tahun Terbit',
            'Penerbit',
            'Kota Terbit'
        ];

    }
}
