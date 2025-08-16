<?php

namespace App\Mail;

use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeeReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Member $member, public $pendingFees)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Membership Fee Reminder',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.fee-reminder',
        );
    }
}