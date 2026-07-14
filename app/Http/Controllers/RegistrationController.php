<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Member;
use App\Models\Participant;

class RegistrationController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(Request $request)
    {
        $today = now()->format('Y-m-d');
        $sevenDaysFromNow = now()->addDays(7)->format('Y-m-d');

        // Filter: Hanya event yang belum lewat tanggal pelaksanaannya 
        // DAN sudah masuk masa pendaftaran (H-7 sebelum pelaksanaan)
        $openEvents = Event::where('start_date', '>=', $today)
            ->whereRaw("start_date - 7 <= TO_DATE(?, 'YYYY-MM-DD')", [$today])
            ->orderBy('start_date', 'asc')
            ->get();

        // Fallback for non-oracle databases or query compatibility
        if (config('database.default') !== 'oracle') {
            $openEvents = Event::where('start_date', '>=', $today)
                ->where('start_date', '<=', $sevenDaysFromNow)
                ->orderBy('start_date', 'asc')
                ->get();
        }

        $selectedEventId = $request->query('id');

        return view('pendaftaran', compact('openEvents', 'selectedEventId'));
    }

    /**
     * Store registration data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'ktm_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Upload file
        $ktmFile = $request->file('ktm_file');
        $fileName = time() . '_' . $request->input('nim') . '.' . $ktmFile->getClientOriginalExtension();
        $ktmFile->move(public_path('uploads/ktm'), $fileName);
        $ktmPath = '/uploads/ktm/' . $fileName;

        // Upsert Member
        $member = Member::updateOrCreate(
            ['nim' => $request->input('nim')],
            [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
            ]
        );

        // Check duplicate registration
        $alreadyRegistered = Participant::where('event_id', $request->input('event_id'))
            ->where('member_id', $member->nim)
            ->exists();

        if ($alreadyRegistered) {
            return redirect()->back()->withInput()->withErrors([
                'nim' => 'NIM ini sudah terdaftar pada kompetisi yang dipilih.'
            ]);
        }

        // Create registration
        Participant::create([
            'member_id' => $member->nim,
            'event_id' => $request->input('event_id'),
            'ktm_path' => $ktmPath,
            'status' => 'Menunggu Verifikasi',
        ]);

        // Load event untuk mendapatkan info biaya
        $event = Event::find($request->input('event_id'));

        return redirect()->back()->with([
            'success_registration' => true,
            'reg_event_title'  => $event->title ?? '',
            'reg_fee'          => $event->registration_fee ?? 0,
            'reg_wa_admin'     => $event->whatsapp_admin ?? null,
            'reg_name'         => $request->input('name'),
            'reg_nim'          => $request->input('nim'),
        ]);
    }
}
