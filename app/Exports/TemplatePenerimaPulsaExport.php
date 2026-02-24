<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TemplatePenerimaPulsaExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    /**
     * @return array
     */
    public function array(): array
    {
        return [
            ['', '', ''], // Baris kosong
            ['', '', ''], // Baris kosong
            ['', '', ''], // Baris kosong
        ];
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'NAMA PENERIMA',
            'NOMOR TELEPON',
            'KETERANGAN'
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Template Penerima Pulsa';
    }
}