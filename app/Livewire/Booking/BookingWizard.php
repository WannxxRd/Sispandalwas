<?php

namespace App\Livewire\Booking;

use App\Models\Area;
use App\Models\Cluster;
use App\Rules\BookingWindowRule;
use App\Services\BookingService;
use App\Services\ClusterAvailabilityService;
use App\Services\DiveSpotAvailabilityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class BookingWizard extends Component
{
    use WithFileUploads;

    public Area $area;

    public int $step = 1;

    public int $passenger_count = 1;

    public $pin_document;

    public $pemkab_document;

    public ?string $entry_date = null;

    public ?int $cluster_id = null;

    public array $cart = [];

    public ?int $selected_session_id = null;

    public array $selected_session_ids = [];

    public ?string $selected_session_date = null;

    public int $selected_divers = 1;

    public bool $showConfirmModal = false;

    public function mount(Area $area): void
    {
        $this->area = $area;

        if (Auth::user()->isBoat() && Auth::user()->boatProfile) {
            $this->passenger_count = Auth::user()->boatProfile->current_passengers;
        }
    }

    public function updatedEntryDate(): void
    {
        $this->cluster_id = null;
    }

    public function getClustersProperty()
    {
        if (! $this->entry_date) {
            return collect();
        }

        $date = Carbon::parse($this->entry_date, 'Asia/Jayapura');

        return $this->area->clusters()
            ->where('is_active', true)
            ->orderBy('code')
            ->get()
            ->map(function (Cluster $cluster) use ($date) {
                $availability = app(ClusterAvailabilityService::class)
                    ->getAvailability($cluster->id, $date);

                return [
                    'id' => $cluster->id,
                    'name' => $cluster->name,
                    'code' => $cluster->code,
                    ...$availability,
                ];
            });
    }

    public function getDiveSpotsProperty()
    {
        if (! $this->cluster_id || ! $this->entry_date) {
            return collect();
        }

        $cluster = Cluster::with(['diveSpots.sessions'])->find($this->cluster_id);

        if (! $cluster) {
            return collect();
        }

        $sessionDate = Carbon::parse($this->entry_date, 'Asia/Jayapura');

        return $cluster->diveSpots->map(function ($spot) use ($sessionDate) {
            $sessions = $spot->sessions->where('is_active', true)->map(function ($session) use ($sessionDate, $spot) {
                $availability = app(DiveSpotAvailabilityService::class)
                    ->sessionAvailability($session->id, $sessionDate, 1);

                return [
                    'id' => $session->id,
                    'label' => $session->timeLabel(),
                    'available' => $spot->is_open && $spot->is_active && $availability['available'],
                    'remaining' => $availability['remaining'],
                    'max' => $availability['max'],
                ];
            });

            return [
                'id' => $spot->id,
                'name' => $spot->name,
                'is_open' => $spot->is_open,
                'sessions' => $sessions->values(),
            ];
        });
    }

    public function goToStep2(): void
    {
        $this->validate([
            'passenger_count' => 'required|integer|min:1',
            'pin_document' => 'required|file|mimes:pdf|max:5120',
            'pemkab_document' => 'required|file|mimes:pdf|max:5120',
            'entry_date' => ['required', 'date', new BookingWindowRule],
            'cluster_id' => 'required|exists:clusters,id',
        ]);

        app(ClusterAvailabilityService::class)
            ->assertAvailable($this->cluster_id, Carbon::parse($this->entry_date, 'Asia/Jayapura'));

        $this->step = 2;
    }

    public function selectSession(int $sessionId, string $sessionDate): void
    {
        $this->selected_session_id = $sessionId;
        $this->selected_session_date = $sessionDate;
    }

    public function addToCart(): void
    {
        $this->validate([
            'selected_session_id' => 'required|exists:dive_spot_sessions,id',
            'selected_session_date' => 'required|date',
            'selected_divers' => 'required|integer|min:1|max:10',
        ]);

        $check = app(DiveSpotAvailabilityService::class)->sessionAvailability(
            $this->selected_session_id,
            Carbon::parse($this->selected_session_date, 'Asia/Jayapura'),
            $this->selected_divers
        );

        if (! $check['available']) {
            $this->addError('cart', 'Kuota sesi dive spot penuh atau ditutup.');

            return;
        }

        $selectedSpot = collect($this->diveSpots)->first(function ($spot) {
            return collect($spot['sessions'])->contains(function ($session) {
                return $session['id'] == $this->selected_session_id;
            });
        });

        $selectedSession = $selectedSpot ? collect($selectedSpot['sessions'])->first(function ($session) {
            return $session['id'] == $this->selected_session_id;
        }) : null;

        $this->cart[] = [
            'session_id' => $this->selected_session_id,
            'session_date' => $this->selected_session_date,
            'divers' => $this->selected_divers,
            'dive_spot_name' => $selectedSpot['name'] ?? 'Dive Spot',
            'session_label' => $selectedSession['label'] ?? 'Sesi terpilih',
        ];

        $this->selected_session_ids = array_values(array_unique(array_merge(
            $this->selected_session_ids,
            [$this->selected_session_id]
        )));

        $this->selected_divers = 1;
        $this->resetErrorBag('cart');
    }

    public function removeFromCart(int $index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);

        $this->selected_session_ids = array_values(array_unique(
            collect($this->cart)->pluck('session_id')->filter()->all()
        ));

        if ($this->selected_session_id && ! in_array($this->selected_session_id, $this->selected_session_ids, true)) {
            $this->selected_session_id = null;
            $this->selected_session_date = null;
        }
    }

    public function openConfirmModal(): void
    {
        if (empty($this->cart)) {
            $this->addError('cart', 'Pilih minimal satu sesi dive spot.');

            return;
        }

        $this->showConfirmModal = true;
    }

    public function confirmBooking(BookingService $bookingService): void
    {
        $pinPath = $this->pin_document->store('bookings/'.Auth::id(), 'local');
        $pemkabPath = $this->pemkab_document->store('bookings/'.Auth::id(), 'local');

        $booking = $bookingService->create([
            'user_id' => Auth::id(),
            'area_id' => $this->area->id,
            'passenger_count' => $this->passenger_count,
            'entry_date' => $this->entry_date,
            'cluster_id' => $this->cluster_id,
            'pin_document_path' => $pinPath,
            'pemkab_document_path' => $pemkabPath,
        ], $this->cart);

        session()->flash('success', 'Booking berhasil! Nomor: '.$booking->booking_number);

        $this->redirect(route('bookings.history'), navigate: true);
    }

    public function render()
    {
        return view('livewire.booking.booking-wizard');
    }
}
