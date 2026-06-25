<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class BookingExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $bookings;
    protected $totalCount;

    public function __construct($bookings, $totalCount)
    {
        $this->bookings = $bookings;
        $this->totalCount = $totalCount;
    }

    public function collection()
    {
        return $this->bookings;
    }

    public function headings(): array
    {
        return [
            'No. Booking',
            'User',
            'Area',
            'Tanggal',
            'Status',
            'Jumlah Penumpang',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->booking_number,
            $booking->user->displayName(),
            $booking->area->name,
            $booking->entry_date->format('d/m/Y'),
            $booking->status,
            $booking->passenger_count,
        ];
    }

    public function title(): string
    {
        return 'Booking History';
    }
}