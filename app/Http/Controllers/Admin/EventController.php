<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $today = now()->startOfDay();
        $events = Event::all()->sortBy(function($event) use ($today) {
            if (!$event->start_date) {
                return [3, 0]; // Default closed or unknown last
            }
            
            $startDate = \Carbon\Carbon::parse($event->start_date)->startOfDay();
            $tglBukaMinus7 = $startDate->copy()->subDays(7);
            
            if ($today->gt($startDate)) {
                $statusOrder = 3; // Ditutup
            } elseif ($today->gt($tglBukaMinus7) && $today->lte($startDate)) {
                $statusOrder = 1; // Dibuka
            } else {
                $statusOrder = 2; // Segera
            }
            
            return [$statusOrder, $startDate->timestamp];
        })->values();

        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'location'          => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:100',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'grade'             => 'nullable|string|max:50',
            'category'          => 'nullable|string|max:100',
            'organizer'         => 'nullable|string|max:255',
            'contact'           => 'nullable|string|max:100',
            'description'       => 'nullable|string',
            'image_file'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url'         => 'nullable|string|max:255',
            'registration_fee'  => 'nullable|integer|min:0',
            'whatsapp_admin'    => 'nullable|string|max:20',
        ]);

        $data = $request->except(['image_file', 'image_url']);
        
        // Handle image upload or image URL
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/events'), $fileName);
            $data['image'] = '/uploads/events/' . $fileName;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        } else {
            // Default fallback image
            $data['image'] = 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=400';
        }

        // Determine status_time automatically
        $currentDate = now()->startOfDay();
        $startDate = $request->filled('start_date') ? \Carbon\Carbon::parse($request->input('start_date'))->startOfDay() : null;

        if ($startDate) {
            if ($currentDate->gt($startDate)) {
                $data['status_time'] = 'Selesai';
            } else {
                $data['status_time'] = 'Akan Datang';
            }
        } else {
            $data['status_time'] = 'Akan Datang';
        }

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'location'          => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:100',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'grade'             => 'nullable|string|max:50',
            'category'          => 'nullable|string|max:100',
            'organizer'         => 'nullable|string|max:255',
            'contact'           => 'nullable|string|max:100',
            'description'       => 'nullable|string',
            'image_file'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url'         => 'nullable|string|max:255',
            'registration_fee'  => 'nullable|integer|min:0',
            'whatsapp_admin'    => 'nullable|string|max:20',
        ]);

        $data = $request->except(['image_file', 'image_url']);

        if ($request->hasFile('image_file')) {
            // Delete old file if local
            if ($event->image && str_starts_with($event->image, '/uploads/events/')) {
                @unlink(public_path($event->image));
            }
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/events'), $fileName);
            $data['image'] = '/uploads/events/' . $fileName;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        }

        // Determine status_time
        $currentDate = now()->startOfDay();
        $startDate = $request->filled('start_date') ? \Carbon\Carbon::parse($request->input('start_date'))->startOfDay() : null;

        if ($startDate) {
            if ($currentDate->gt($startDate)) {
                $data['status_time'] = 'Selesai';
            } else {
                $data['status_time'] = 'Akan Datang';
            }
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        // Delete image file if local
        if ($event->image && str_starts_with($event->image, '/uploads/events/')) {
            @unlink(public_path($event->image));
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus!');
    }
}
