<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return MasterItem::with('categoryItems')->get();
    }

    public function map($item): array
    {
        $categoryNames = $item->categoryItems->pluck('nama')->implode(', ');
        $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);

        return [
            $item->id,
            $categoryNames,
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba,
            $hargaJual,
        ];
    }

    public function headings(): array
    {
        return ['No', 'Nama Kategori', 'Nama Items', 'Supplier', 'Harga', 'Laba', 'Harga Jual'];
    }
}
