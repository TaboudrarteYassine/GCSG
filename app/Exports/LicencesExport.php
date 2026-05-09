<?php

namespace App\Exports;

use App\Models\Licence;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LicencesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Licence::with(['client', 'product'])->get();
    }

    public function headings(): array
    {
        return ['#', 'Licence Key', 'Client', 'Product', 'Purchase Date', 'Expiry Date', 'Status', 'Seats'];
    }

    public function map($licence): array
    {
        return [
            $licence->id,
            $licence->licence_key,
            $licence->client->name ?? '-',
            $licence->product->name ?? '-',
            $licence->purchase_date->format('Y-m-d'),
            $licence->expiry_date->format('Y-m-d'),
            $licence->status,
            $licence->seats,
        ];
    }
}
