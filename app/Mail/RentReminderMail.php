<?php

namespace App\Mail;

use App\Models\Tenants;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class RentReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $tenant;
    public $currentMonth;
    public $currentYear;

    /**
     * Create a new message instance.
     */
    public function __construct(Tenants $tenant)
    {
        $this->tenant = $tenant;
        $this->currentMonth = Carbon::now()->format('F');
        $this->currentYear = Carbon::now()->format('Y');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Rent Payment Reminder for {$this->currentMonth} {$this->currentYear}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.rent-reminder',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

