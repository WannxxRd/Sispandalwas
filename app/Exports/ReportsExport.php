<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportsExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $bookings;

    public function __construct($bookings)
    {
        $this->bookings = $bookings;
    }

    public function collection()
    {
        return $this->bookings;
    }

    public function headings(): array
    {
        return [
            'No',
            'Cluster',
            'Nama',
            'Nama Operator',
            'No. Telp',
            'Tgl Masuk',
            'Tgl Keluar',
            'Dive Spot / Jam',
        ];
    }

    public function map($booking): array
    {
        static $no = 0;
        $no++;

        $sessions = [];
        foreach ($booking->diveSessions as $session) {
            $sessions[] = $session->diveSpotSession->diveSpot->name . ' (' . substr($session->diveSpotSession->start_time, 0, 5) . '-' . substr($session->diveSpotSession->end_time, 0, 5) . ')';
        }
        $sessionsStr = implode(", ", $sessions);

        return [
            $no,
            $booking->bookingCluster?->cluster?->name ?? '-',
            $booking->user->displayName(),
            $booking->user->getOperatorName(),
            $booking->user->phone ?? '-',
            $booking->entry_date->format('d-m-Y'),
            $booking->exit_at ? $booking->exit_at->format('d-m-Y') : '-',
            $sessionsStr,
        ];
    }

    public function title(): string
    {
        return 'Laporan Riwayat Pemesanan';
    }
}
