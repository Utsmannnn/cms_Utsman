<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvents = Event::count();
        $needVerification = Participant::where('status', 'Menunggu Verifikasi')->count();
        $activeParticipants = Participant::where('status', 'Berkas Valid')->count();
        
        // Mock income as 50k IDR per verified participant
        $totalIncome = $activeParticipants * 50000;
        $totalIncomeFormatted = 'Rp ' . number_format($totalIncome, 0, ',', '.');

        // Fetch latest registrations
        $latestRegistrations = Participant::with(['event', 'member'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Fetch pending admin approvals
        $pendingAdmins = User::where('role', 'admin')
            ->where('is_confirmed_admin', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalEvents',
            'needVerification',
            'activeParticipants',
            'totalIncomeFormatted',
            'latestRegistrations',
            'pendingAdmins'
        ));
    }

    /**
     * Approve a pending admin account.
     */
    public function approveAdmin($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        $admin->update(['is_confirmed_admin' => 1]);

        return redirect()->route('admin.dashboard')->with('success', "Akun administrator '{$admin->name}' berhasil dikonfirmasi dan diaktifkan!");
    }

    /**
     * Reject/delete a pending admin account.
     */
    public function rejectAdmin($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        $adminName = $admin->name;
        
        // Delete avatar file if exists
        if ($admin->avatar && file_exists(public_path('uploads/avatars/' . $admin->avatar))) {
            @unlink(public_path('uploads/avatars/' . $admin->avatar));
        }

        $admin->delete();

        return redirect()->route('admin.dashboard')->with('success', "Pendaftaran akun administrator '{$adminName}' berhasil ditolak dan dihapus.");
    }
}
