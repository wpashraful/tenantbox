<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'mail:test {email=test@example.com}';
    protected $description = 'Send a test email to verify mail configuration';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Sending test email to: {$email}");
        $this->info("Using mailer: " . config('mail.default'));
        $this->info("SMTP Host: " . config('mail.mailers.smtp.host'));
        $this->info("SMTP Port: " . config('mail.mailers.smtp.port'));
        
        try {
            Mail::raw('This is a test email from Laravel. If you receive this, your mail configuration is working correctly!', function ($message) use ($email) {
                $message->to($email)
                    ->subject('Test Email - ' . now()->format('Y-m-d H:i:s'));
            });
            
            $this->info("✓ Email sent successfully!");
            $this->info("Check MailHog at: http://localhost:8025");
            
        } catch (\Exception $e) {
            $this->error("✗ Failed to send email: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
