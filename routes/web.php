<?php

use App\Http\Controllers\HomeController;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ManageAdmins;
use App\Livewire\Admin\ManageAreas;
use App\Livewire\Admin\ManageBookings;
use App\Livewire\Admin\ManageClusters;
use App\Livewire\Admin\ManageDiveSpots;
use App\Livewire\Admin\ManageUsers;
use App\Livewire\Admin\ManageAdmins as ManageAdminsOriginal; // just in case
use App\Livewire\Admin\Reports;
use App\Livewire\Admin\ManageUsersNew;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Booking\BookingHistory;
use App\Livewire\UserProfile;
use App\Models\Area;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::get('/peta-kawasan', [HomeController::class, 'conservationMap'])->name('conservation.map');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/areas/{area:slug}/book', function (Area $area) {
        if ($area->cluster_count === 0) {
            abort(404);
        }

        return view('booking.create', compact('area'));
    })->name('areas.book');

    Route::get('/bookings/history', BookingHistory::class)->name('bookings.history');
    Route::get('/profile', UserProfile::class)->name('profile');
});

Route::prefix('admin')->middleware(['auth', 'active', 'admin'])->group(function () {
    Route::get('/', Dashboard::class)->name('admin.dashboard');
    Route::get('/bookings', ManageBookings::class)->name('admin.bookings');
    Route::get('/users', ManageUsersNew::class)->name('admin.users');
    Route::get('/areas', ManageAreas::class)->name('admin.areas');
    Route::get('/clusters', ManageClusters::class)->name('admin.clusters');
    Route::get('/dive-spots', ManageDiveSpots::class)->name('admin.dive-spots');
    Route::get('/admins', ManageAdmins::class)->name('admin.admins');
    Route::get('/reports', Reports::class)->name('admin.reports');
});



