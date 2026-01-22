<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        // Global scope automatically filters by user_id
        $settings = Settings::first();
        
        // If no settings exist, create default settings
        if (!$settings) {
            // user_id is automatically set by BelongsToUser trait
            $settings = Settings::create([
                'default_due_date' => 5,
                'currency' => 'USD',
                'timezone' => 'Asia/Dhaka',
            ]);
        }

        return Inertia::render('Settings', [
            'settings' => $settings,
            'user' => [
                'name' => auth()->user()->name ?? 'Landlord',
                'initials' => $this->getInitials(auth()->user()->name ?? 'Landlord')
            ]
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'bkash_number' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'payment_instructions' => 'nullable|string',
            'default_due_date' => 'required|integer|min:1|max:31',
            'currency' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
            'reminder_day' => 'nullable|integer|min:1|max:31',
            'reminder_time' => 'nullable|date_format:H:i',
        ]);

        // Global scope automatically filters by user_id
        $settings = Settings::first();
        
        if ($settings) {
            $settings->update($validated);
        } else {
            // user_id is automatically set by BelongsToUser trait
            $settings = Settings::create($validated);
        }

        return redirect()->back()->with('success', 'Settings updated successfully');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Removed gif for security
        ]);

        $file = $request->file('logo');
        
        // Additional security: verify file extension
        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        
        if (!in_array($extension, $allowedExtensions)) {
            return redirect()->back()->withErrors(['logo' => 'Invalid file type. Only JPG and PNG allowed.']);
        }
        
        // Verify MIME type
        $mimeType = $file->getMimeType();
        $allowedMimeTypes = ['image/jpeg', 'image/png'];
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            return redirect()->back()->withErrors(['logo' => 'Invalid file format.']);
        }

        // Global scope automatically filters by user_id
        $settings = Settings::firstOrFail();

        // Delete old logo if exists
        if ($settings->logo_path) {
            Storage::disk('public')->delete($settings->logo_path);
        }

        // Generate safe filename to prevent directory traversal
        $filename = 'logo_' . auth()->id() . '_' . time() . '.' . $extension;
        $path = $file->storeAs('logos', $filename, 'public');
        
        $settings->update(['logo_path' => $path]);

        return redirect()->back()->with('success', 'Logo uploaded successfully');
    }

    public function toggleAutoEmail(Request $request)
    {
        // Global scope automatically filters by user_id
        $settings = Settings::first();
        
        // If no settings exist, create default settings with auto_email_enabled = true
        if (!$settings) {
            // user_id is automatically set by BelongsToUser trait
            $settings = Settings::create([
                'default_due_date' => 5,
                'currency' => 'USD',
                'timezone' => 'Asia/Dhaka',
                'auto_email_enabled' => true,
            ]);
            
            return redirect()->back()->with([
                'success' => true,
                'auto_email_enabled' => true,
                'message' => 'Auto-email feature enabled successfully',
            ]);
        }
        
        // Toggle the auto_email_enabled value
        $newValue = !$settings->auto_email_enabled;
        $settings->update(['auto_email_enabled' => $newValue]);
        
        return redirect()->back()->with([
            'success' => true,
            'auto_email_enabled' => $newValue,
            'message' => $newValue 
                ? 'Monthly rent reminder emails enabled' 
                : 'Monthly rent reminder emails disabled',
        ]);
    }

    public function sendRemindersNow(Request $request)
    {
        try {
            // Run the artisan command with a flag to bypass schedule check
            \Artisan::call('rent:send-emails', ['--force' => true, '--user' => auth()->id()]);
            
            $output = \Artisan::output();
            
            // Parse the output to get statistics
            preg_match('/Total Emails Sent Successfully: (\d+)/', $output, $matches);
            $emailsSent = $matches[1] ?? 0;
            
            return redirect()->back()->with([
                'success' => true,
                'message' => $emailsSent > 0 
                    ? "Successfully sent {$emailsSent} reminder email(s)!" 
                    : 'No reminder emails needed at this time. All tenants have either paid or their due dates haven\'t passed yet.',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'error' => true,
                'message' => 'Failed to send reminder emails: ' . $e->getMessage(),
            ]);
        }
    }

    private function getInitials($name)
    {
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($name, 0, 2));
    }
}
