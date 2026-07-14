<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\ParticipantController as AdminParticipantController;
use Illuminate\Support\Facades\Route;
use App\Models\Event;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Jalur Rute Halaman Beranda Utama
Route::get('/', function () {
    // Ambil 3 event terdekat yang akan datang
    $featuredEvents = Event::where('start_date', '>=', now()->startOfDay())
        ->orderBy('start_date', 'asc')
        ->take(3)
        ->get();
        
    $today = now()->startOfDay();
    $totalEvents = Event::count();
    $totalParticipants = \App\Models\Participant::count();
    $totalMembers = \App\Models\Member::count();
    
    // Open registrations: events where today is between start_date - 7 and start_date
    $openRegistrations = Event::all()->filter(function($evt) use ($today) {
        $startDate = \Carbon\Carbon::parse($evt->start_date)->startOfDay();
        $openDate = $startDate->copy()->subDays(7);
        return $today->gte($openDate) && $today->lte($startDate);
    })->count();
    
    // Ongoing events: events where today is between start_date and end_date
    $ongoingEvents = Event::all()->filter(function($evt) use ($today) {
        $startDate = \Carbon\Carbon::parse($evt->start_date)->startOfDay();
        $endDate = $evt->end_date ? \Carbon\Carbon::parse($evt->end_date)->startOfDay() : $startDate;
        return $today->gte($startDate) && $today->lte($endDate);
    })->count();

    return view('beranda', compact(
        'featuredEvents', 
        'totalEvents', 
        'totalParticipants', 
        'totalMembers', 
        'openRegistrations', 
        'ongoingEvents'
    ));
})->name('index');

// 2. Jalur Rute Halaman Eksplorasi Kejuaraan
Route::get('/kejuaraan', function () {
    $searchKeyword = request('search', '');
    $selectedGrade = request('grade', 'Semua grade');
    $selectedStatus = request('status', 'Semua status');
    
    $query = Event::query();
    
    if (!empty($searchKeyword)) {
        $query->where(function($q) use ($searchKeyword) {
            $q->where('title', 'like', '%' . $searchKeyword . '%')
              ->orWhere('city', 'like', '%' . $searchKeyword . '%');
        });
    }
    
    if ($selectedGrade !== 'Semua grade') {
        $query->where('grade', $selectedGrade);
    }
    
    $events = $query->orderBy('start_date', 'asc')->get();
    $today = now()->startOfDay();
    
    // Filter berdasarkan status
    if ($selectedStatus !== 'Semua status') {
        $events = $events->filter(function($event) use ($selectedStatus, $today) {
            $startDate = \Carbon\Carbon::parse($event->start_date)->startOfDay();
            $openDate = $startDate->copy()->subDays(7);
            
            if ($today->gt($startDate)) {
                $actualStatus = 'Ditutup';
            } elseif ($today->gte($openDate)) {
                $actualStatus = 'Dibuka';
            } else {
                $actualStatus = 'Segera';
            }
            return $actualStatus === $selectedStatus;
        });
    }

    // Detail Event jika ID dilewatkan
    $selectedEvent = null;
    $eventId = request('id');
    if ($eventId) {
        $selectedEvent = Event::find($eventId);
    }
    
    // Hitung jumlah pendaftaran Dibuka dan Segera
    $rawEvents = Event::all();
    $countBuka = 0;
    $countSegera = 0;
    foreach ($rawEvents as $evt) {
        $tBuka = \Carbon\Carbon::parse($evt->start_date)->startOfDay();
        $tBukaMinus7 = $tBuka->copy()->subDays(7);
        
        if ($today->gt($tBuka)) {
            // Ditutup
        } elseif ($today->gte($tBukaMinus7)) {
            $countBuka++;
        } else {
            $countSegera++;
        }
    }

    return view('kejuaraan', compact(
        'events', 
        'selectedEvent', 
        'countBuka', 
        'countSegera', 
        'searchKeyword', 
        'selectedGrade', 
        'selectedStatus'
    ));
});

// 4. Jalur Rute Halaman Statis / Fakultas
Route::get('/tentang', function () {
    return view('tentang');
});
Route::get('/informasi', function () {
    return view('informasi');
});
Route::get('/kontak', function () {
    return view('kontak');
});

/* ==========================================================================
   SISTEM OTENTIKASI & BACKOFFICE ADMIN
   ========================================================================== */

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('index');
    }
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // 3. Jalur Rute Pendaftaran (GET & POST) - Terproteksi Login
    Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('pendaftaran');
    Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('pendaftaran.store');

    // Hanya untuk peserta (role: 'user') — admin diarahkan di controller
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Grup Rute Admin (Terproteksi oleh Auth dan IsAdmin middleware)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/users/{id}/approve', [AdminDashboardController::class, 'approveAdmin'])->name('admin.users.approve');
    Route::delete('/admin/users/{id}/reject', [AdminDashboardController::class, 'rejectAdmin'])->name('admin.users.reject');
    
    // CRUD Event Kejuaraan
    Route::resource('/admin/events', AdminEventController::class)->names('admin.events');
    
    // Manajemen Peserta
    Route::get('/admin/participants', [AdminParticipantController::class, 'index'])->name('admin.participants.index');
    Route::post('/admin/participants/{id}/verify', [AdminParticipantController::class, 'verify'])->name('admin.participants.verify');
    Route::delete('/admin/participants/{id}', [AdminParticipantController::class, 'destroy'])->name('admin.participants.destroy');

    // Pengaturan Akun Admin Khusus
    Route::get('/admin/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::patch('/admin/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/profile/avatar', [\App\Http\Controllers\Admin\ProfileController::class, 'updateAvatar'])->name('admin.profile.avatar');
    Route::patch('/admin/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('admin.profile.password');
});

require __DIR__.'/auth.php';