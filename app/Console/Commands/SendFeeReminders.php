<?php

namespace App\Console\Commands;

use App\Models\Member;
use App\Models\Notification;
use App\Mail\FeeReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendFeeReminders extends Command
{
    protected $signature = 'fees:send-reminders';
    protected $description = 'Send fee reminders to members with pending dues';

    public function handle()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Get approved members with pending fees
        $membersWithPendingFees = Member::where('status', 'active')
            ->whereHas('membershipFees', function ($query) use ($currentMonth, $currentYear) {
                $query->where('status', 'pending')
                      ->where(function ($q) use ($currentMonth, $currentYear) {
                          $q->where('year', '<', $currentYear)
                            ->orWhere(function ($q2) use ($currentMonth, $currentYear) {
                                $q2->where('year', $currentYear)
                                   ->where('month', '<=', $currentMonth);
                            });
                      });
            })->with(['user', 'membershipFees' => function ($query) {
                $query->where('status', 'pending');
            }])->get();

        $remindersSent = 0;

        foreach ($membersWithPendingFees as $member) {
            $pendingFees = $member->pendingFees()->get();
            
            if ($pendingFees->count() > 0) {
                // Send email
                Mail::to($member->user->email)->queue(new FeeReminderMail($member, $pendingFees));
                
                // Create notification
                Notification::create([
                    'user_id' => $member->user_id,
                    'type' => 'fee_due',
                    'title' => 'Membership Fee Reminder',
                    'message' => 'You have pending membership fees. Please pay to continue your membership.',
                    'data' => [
                        'pending_amount' => $pendingFees->sum('amount'),
                        'pending_count' => $pendingFees->count()
                    ],
                    'email_sent' => true
                ]);
                
                $remindersSent++;
            }
        }

        $this->info("Fee reminders sent to {$remindersSent} members.");
        return 0;
    }
}