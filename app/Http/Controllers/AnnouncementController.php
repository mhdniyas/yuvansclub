<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;
use App\Mail\AnnouncementMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Gate;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('creator')
            ->when(!Gate::allows('admin-access'), function ($query) {
                return $query->where('status', 'published');
            })
            ->latest()
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        Gate::authorize('admin-access');
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,urgent,event,fee_reminder',
            'status' => 'required|in:draft,published'
        ]);

        $announcement = Announcement::create([
            ...$validated,
            'created_by' => auth()->id(),
            'published_at' => $validated['status'] === 'published' ? now() : null
        ]);

        if ($announcement->status === 'published') {
            $this->sendAnnouncementEmails($announcement);
        }

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement)
    {
        if ($announcement->status === 'draft') {
            Gate::authorize('admin-access');
        }
        
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        Gate::authorize('admin-access');
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,urgent,event,fee_reminder',
            'status' => 'required|in:draft,published'
        ]);

        $wasPublished = $announcement->status === 'published';
        
        $announcement->update([
            ...$validated,
            'published_at' => $validated['status'] === 'published' ? ($announcement->published_at ?? now()) : null
        ]);

        if (!$wasPublished && $announcement->status === 'published') {
            $this->sendAnnouncementEmails($announcement);
        }

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        Gate::authorize('admin-access');
        $announcement->delete();
        
        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    private function sendAnnouncementEmails(Announcement $announcement)
    {
        $users = User::where(function($query) {
            $query->whereHas('roles', function($q) {
                $q->where('is_admin', true);
            })->orWhereHas('member', function($q) {
                $q->where('status', 'active');
            });
        })->get();

        foreach ($users as $user) {
            Mail::to($user->email)->queue(new AnnouncementMail($announcement));
        }

        $announcement->update(['email_sent' => true]);
    }
}