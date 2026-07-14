<?php

namespace App\Livewire\Admin;

use App\Exports\BookingExport;
use App\Livewire\Concerns\HasSorting;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('layouts.admin')]
class ManageBookings extends Component
{
    use WithPagination, HasSorting;

    public string $search = '';

    public string $filterArea = '';

    public string $filterStatus = '';

    public string $filterStartDate = '';

    public string $filterEndDate = '';

    public function deleteBooking(int $id): void
    {
        Booking::findOrFail($id)->delete();
        session()->flash('success', 'Booking dihapus.');
    }

    public function updateStatus(int $id, string $status): void
    {
        Booking::findOrFail($id)->update(['status' => $status]);
        session()->flash('success', 'Status booking diperbarui.');
    }

    public function exportPdf()
    {
        $query = Booking::with(['user.boatProfile', 'user.landbaseProfile', 'area', 'bookingCluster.cluster'])
            ->when($this->search, fn ($q) => $q->where('booking_number', 'like', '%' . $this->search . '%'))
            ->when($this->filterArea, fn ($q) => $q->where('area_id', $this->filterArea))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterStartDate, fn ($q) => $q->whereDate('entry_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn ($q) => $q->whereDate('entry_date', '<=', $this->filterEndDate));

        $bookings = $query->latest()->get();
        $totalCount = $bookings->count();

        $pdf = Pdf::loadView('livewire.admin.booking-pdf', compact('bookings', 'totalCount'))
            ->setPaper('a4', 'landscape');

        $filename = "booking-history-" . now()->format('Y-m-d') . ".pdf";

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }

    public function exportExcel()
    {
        $query = Booking::with(['user.boatProfile', 'user.landbaseProfile', 'area', 'bookingCluster.cluster'])
            ->when($this->search, fn ($q) => $q->where('booking_number', 'like', '%' . $this->search . '%'))
            ->when($this->filterArea, fn ($q) => $q->where('area_id', $this->filterArea))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterStartDate, fn ($q) => $q->whereDate('entry_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn ($q) => $q->whereDate('entry_date', '<=', $this->filterEndDate));

        $bookings = $query->latest()->get();
        $totalCount = $bookings->count();

        $filename = "booking-history-" . now()->format('Y-m-d') . ".xlsx";

        return Excel::download(new BookingExport($bookings, $totalCount), $filename);
    }

    public function render()
    {
        $query = Booking::with(['user.boatProfile', 'user.landbaseProfile', 'area', 'bookingCluster.cluster'])
            ->when($this->search, fn ($q) => $q->where('booking_number', 'like', '%' . $this->search . '%'))
            ->when($this->filterArea, fn ($q) => $q->where('area_id', $this->filterArea))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterStartDate, fn ($q) => $q->whereDate('entry_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn ($q) => $q->whereDate('entry_date', '<=', $this->filterEndDate));

        $bookings = $this->applySorting($query, 'created_at', 'desc')->paginate(10);
        $areas = \App\Models\Area::orderBy('name')->get();

        $allFiltered = Booking::when($this->search, fn ($q) => $q->where('booking_number', 'like', '%' . $this->search . '%'))
            ->when($this->filterArea, fn ($q) => $q->where('area_id', $this->filterArea))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterStartDate, fn ($q) => $q->whereDate('entry_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn ($q) => $q->whereDate('entry_date', '<=', $this->filterEndDate));

        $bookingCount = $allFiltered->count();
        $statusCounts = $allFiltered->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('livewire.admin.manage-bookings', compact('bookings', 'areas', 'bookingCount', 'statusCounts'));
    }
}
