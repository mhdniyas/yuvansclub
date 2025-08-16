<?php

namespace App\Mail;

use App\Models\FinancialReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public FinancialReport $report)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Monthly Financial Report - ' . $this->report->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.monthly-report',
        );
    }
}