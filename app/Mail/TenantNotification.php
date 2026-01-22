<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TenantNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $tenant;
    public $customMessage;
    public $notificationType;

    /**
     * Create a new message instance.
     */
    public function __construct($tenant, $message, $notificationType)
    {
        $this->tenant = $tenant;
        $this->customMessage = $message;
        $this->notificationType = $notificationType;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = match($this->notificationType) {
            'payment_reminder' => 'Payment Reminder - ' . $this->tenant->property_unit,
            'late_payment' => 'Late Payment Notice - ' . $this->tenant->property_unit,
            'partial_payment' => 'Partial Payment Reminder - ' . $this->tenant->property_unit,
            default => 'Message from Your Landlord'
        };

        return $this->subject($subject)
                    ->view('emails.tenant-notification');
    }
}
