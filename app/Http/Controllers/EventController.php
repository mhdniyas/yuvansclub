<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Mail\EventNotificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('creator')
            ->when(!Gate::allows('admin-access'), function ($query) {
                return $query->where('status', 'published');
            })
            ->latest()
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        Gate::authorize('admin-access');
        return view('events.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'nullable|string|max:255',
            'fee' => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published'
        ]);

        $event = Event::create([
            ...$validated,
            'created_by' => auth()->id()
        ]);

        if ($event->status === 'published') {
            $this->sendEventEmails($event);
        }

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        if ($event->status === 'draft') {
            Gate::authorize('admin-access');
        }
        
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        Gate::authorize('admin-access');
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'nullable|string|max:255',
            'fee' => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published'
        ]);

        $wasPublished = $event->status === 'published';
        $event->update($validated);

        if (!$wasPublished && $event->status === 'published') {
            $this->sendEventEmails($event);
        }

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        Gate::authorize('admin-access');
        $event->delete();
        
        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }

    private function sendEventEmails(Event $event)
    {
        $users = User::where(function($query) {
            $query->whereHas('roles', function($q) {
                $q->where('is_admin', true);
            })->orWhereHas('member', function($q) {
                $q->where('status', 'active');
            });
        })->get();

        foreach ($users as $user) {
            Mail::to($user->email)->queue(new EventNotificationMail($event));
        }

        $event->update(['email_sent' => true]);
    }
}