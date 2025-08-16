<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use App\Mail\CustomMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Gate;

class MailController extends Controller
{
    public function index()
    {
        Gate::authorize('admin-access');
        return view('mails.index');
    }

    public function compose()
    {
        Gate::authorize('admin-access');
        $users = User::whereHas('member', function($q) {
            $q->where('status', 'active');
        })->orWhereHas('roles', function($q) {
            $q->where('is_admin', true);
        })->get();
        
        return view('mails.compose', compact('users'));
    }

    public function send(Request $request)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'recipients' => 'required|array',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        $recipients = User::whereIn('id', $validated['recipients'])->get();
        
        foreach ($recipients as $user) {
            Mail::to($user->email)->queue(new CustomMail($validated['subject'], $validated['message']));
            
            Notification::create([
                'user_id' => $user->id,
                'type' => 'mail',
                'title' => $validated['subject'],
                'message' => $validated['message'],
                'email_sent' => true
            ]);
        }

        return redirect()->route('mails.index')->with('success', 'Mail sent to ' . $recipients->count() . ' recipients.');
    }
}