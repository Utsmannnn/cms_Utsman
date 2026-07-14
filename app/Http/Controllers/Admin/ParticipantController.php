<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /**
     * Display a listing of participants.
     */
    public function index()
    {
        $participants = Participant::with(['event', 'member'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.participants.index', compact('participants'));
    }

    /**
     * Update verification status of a participant.
     */
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Menunggu Verifikasi,Berkas Valid,Berkas Tidak Valid',
        ]);

        $participant = Participant::findOrFail($id);
        $participant->status = $request->input('status');
        $participant->save();

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui menjadi: ' . $participant->status);
    }

    /**
     * Remove the specified participant registration.
     */
    public function destroy($id)
    {
        $participant = Participant::findOrFail($id);
        
        // Delete KTM file if local
        if ($participant->ktm_path && file_exists(public_path($participant->ktm_path))) {
            @unlink(public_path($participant->ktm_path));
        }

        $participant->delete();

        return redirect()->route('admin.participants.index')->with('success', 'Pendaftaran peserta berhasil dihapus!');
    }
}
