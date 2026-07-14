<?php

namespace App\Livewire\Admin;

use App\Exports\ReportsExport;
use App\Models\Booking;
use App\Models\Cluster;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('layouts.admin')]
class Reports extends Component
{
    use WithPagination;

    // Temporary filter properties
    public string $tempCluster = '';
    public string $tempStartDate = '';
    public string $tempEndDate = '';

    // Active filter properties
    public string $filterCluster = '';
    public string $filterStartDate = '';
    public string $filterEndDate = '';

    protected $queryString = [
        'filterCluster' => ['except' => ''],
        'filterStartDate' => ['except' => ''],
        'filterEndDate' => ['except' => ''],
    ];

    public function applyFilter(): void
    {
        $this->filterCluster = $this->tempCluster;
        $this->filterStartDate = $this->tempStartDate;
        $this->filterEndDate = $this->tempEndDate;
        $this->resetPage();
    }

    protected function getBookingsQuery()
    {
        return Booking::forReport()
            ->with(['user.boatProfile', 'user.landbaseProfile', 'bookingCluster.cluster', 'diveSessions.diveSpotSession.diveSpot'])
            ->when($this->filterCluster, function ($q) {
                $q->whereHas('bookingCluster', fn ($sq) => $sq->where('cluster_id', $this->filterCluster));
            })
            ->when($this->filterStartDate, fn ($q) => $q->whereDate('entry_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn ($q) => $q->whereDate('entry_date', '<=', $this->filterEndDate));
    }

    public function exportPdf()
    {
        $bookings = $this->getBookingsQuery()->latest()->get();
        $totalCount = $bookings->count();

        $clusterName = '';
        if ($this->filterCluster) {
            $clusterName = Cluster::find($this->filterCluster)?->name ?? '';
        }

        $pdf = Pdf::loadView('livewire.admin.reports-pdf', [
            'bookings' => $bookings,
            'totalCount' => $totalCount,
            'clusterName' => $clusterName,
            'startDate' => $this->filterStartDate,
            'endDate' => $this->filterEndDate,
        ])->setPaper('a4', 'landscape');

        $filename = "laporan-pemesanan-" . now()->format('Y-m-d') . ".pdf";

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }

    public function exportExcel()
    {
        $bookings = $this->getBookingsQuery()->latest()->get();
        $filename = "laporan-pemesanan-" . now()->format('Y-m-d') . ".xlsx";

        return Excel::download(new ReportsExport($bookings), $filename);
    }

    public function render()
    {
        $bookings = $this->getBookingsQuery()->latest()->paginate(10);
        $clusters = Cluster::with('area')->orderBy('name')->get();

        return view('livewire.admin.reports', compact('bookings', 'clusters'));
    }
}
