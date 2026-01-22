<?php

namespace App\Console\Commands;

use App\Models\Tenants;
use App\Mail\RentReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendRentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rent:send-emails 
                            {--force : Bypass schedule check and send immediately}
                            {--user= : Send only for specific user ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send monthly rent reminder emails to tenants whose landlords have auto-email enabled';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting rent reminder email process...');
        
        // Get current date and time
        $currentDay = Carbon::now()->day;
        $currentHour = Carbon::now()->hour;
        $currentMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        
        // Statistics
        $totalProcessed = 0;
        $totalEmailsSent = 0;
        $totalErrors = 0;
        $totalSkippedSchedule = 0;
        $usersWithAutoEmail = [];
        
        // Check for command options
        $forceMode = $this->option('force');
        $specificUserId = $this->option('user');
        
        if ($forceMode) {
            $this->info('Running in FORCE mode - bypassing schedule checks');
        }
        
        if ($specificUserId) {
            $this->info("Filtering for user ID: {$specificUserId}");
        }
        
        try {
            // Fetch tenants with multi-user aware logic
            // Only get tenants whose user has auto_email_enabled = true
            $query = Tenants::where('status', 'active')
                ->whereNotNull('email')
                ->whereHas('user', function ($userQuery) use ($specificUserId) {
                    $userQuery->whereHas('settings', function ($settingsQuery) {
                        $settingsQuery->where('auto_email_enabled', true);
                    });
                    
                    // Filter by specific user if provided
                    if ($specificUserId) {
                        $userQuery->where('id', $specificUserId);
                    }
                })
                ->with(['user.settings', 'payments']); // Eager load relationships
            
            $eligibleTenants = $query->get();
            
            $this->info("Found {$eligibleTenants->count()} eligible tenants with auto-email enabled.");
            
            if ($eligibleTenants->isEmpty()) {
                $this->warn('No eligible tenants found. Either no users have auto-email enabled or no active tenants exist.');
                Log::info('Rent Reminder: No eligible tenants found.');
                return Command::SUCCESS;
            }
            
            // Process each tenant
            foreach ($eligibleTenants as $tenant) {
                $totalProcessed++;
                
                // Track which users have auto-email enabled
                if ($tenant->user && !in_array($tenant->user->id, $usersWithAutoEmail)) {
                    $usersWithAutoEmail[] = $tenant->user->id;
                }
                
                try {
                    // Get landlord's reminder schedule settings
                    $settings = $tenant->user->settings;
                    $reminderDay = $settings->reminder_day ?? 1;
                    $reminderTime = $settings->reminder_time ? Carbon::parse($settings->reminder_time)->hour : 9;
                    
                    // Check if today matches the landlord's reminder schedule (skip if force mode)
                    if (!$forceMode && ($currentDay != $reminderDay || $currentHour != $reminderTime)) {
                        $totalSkippedSchedule++;
                        continue; // Skip this tenant, not the right day/time for their landlord
                    }
                    
                    // Check if tenant has paid for current month
                    $paidThisMonth = $tenant->payments()
                        ->where('rent_month', $currentMonth)
                        ->sum('amount');
                    
                    $rentAmount = $tenant->rent_amount;
                    $tenantDueDate = $tenant->due_date;
                    
                    // Only send reminder if:
                    // 1. Today matches landlord's reminder_day
                    // 2. Current hour matches landlord's reminder_time
                    // 3. Payment is incomplete or missing
                    // 4. Current day is past the tenant's due date
                    if ($paidThisMonth < $rentAmount && $currentDay > $tenantDueDate) {
                        Mail::to($tenant->email)->send(new RentReminderMail($tenant));
                        
                        $totalEmailsSent++;
                        
                        $this->line("✓ Email sent to: {$tenant->name} ({$tenant->email}) - User: {$tenant->user->name} - Due: {$tenantDueDate}th");
                        
                        Log::info("Rent Reminder sent to tenant: {$tenant->name} (ID: {$tenant->id})", [
                            'tenant_id' => $tenant->id,
                            'tenant_email' => $tenant->email,
                            'user_id' => $tenant->user_id,
                            'rent_amount' => $rentAmount,
                            'paid_amount' => $paidThisMonth,
                            'due_date' => $tenantDueDate,
                            'current_day' => $currentDay,
                            'reminder_day' => $reminderDay,
                            'reminder_hour' => $reminderTime,
                        ]);
                    } elseif ($paidThisMonth >= $rentAmount) {
                        $this->line("⊘ Skipped {$tenant->name} - Already paid (${$paidThisMonth} >= ${$rentAmount})");
                    } elseif ($currentDay <= $tenantDueDate) {
                        $this->line("⏳ Skipped {$tenant->name} - Due date not reached yet (Today: {$currentDay}, Due: {$tenantDueDate})");
                    }
                    
                } catch (\Exception $e) {
                    $totalErrors++;
                    $this->error("✗ Failed to send email to {$tenant->name}: {$e->getMessage()}");
                    
                    Log::error("Rent Reminder failed for tenant: {$tenant->name} (ID: {$tenant->id})", [
                        'tenant_id' => $tenant->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            }
            
            // Summary Report
            $this->newLine();
            $this->info('═══════════════════════════════════════');
            $this->info('       RENT REMINDER SUMMARY');
            $this->info('═══════════════════════════════════════');
            $this->info("Total Eligible Tenants Processed: {$totalProcessed}");
            $this->info("Skipped (Schedule Mismatch): {$totalSkippedSchedule}");
            $this->info("Total Emails Sent Successfully: {$totalEmailsSent}");
            $this->info("Total Errors Encountered: {$totalErrors}");
            $this->info("Users with Auto-Email Enabled: " . count($usersWithAutoEmail));
            $this->info('═══════════════════════════════════════');
            
            Log::info('Rent Reminder Process Completed', [
                'total_processed' => $totalProcessed,
                'emails_sent' => $totalEmailsSent,
                'errors' => $totalErrors,
                'users_with_auto_email' => count($usersWithAutoEmail),
            ]);
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error("Critical error in rent reminder process: {$e->getMessage()}");
            Log::error('Rent Reminder Critical Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return Command::FAILURE;
        }
    }
}

