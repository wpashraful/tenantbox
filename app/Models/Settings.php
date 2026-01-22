<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\BelongsToUser;

class Settings extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = [
        'user_id',
        'company_name',
        'address',
        'phone',
        'email',
        'logo_path',
        'bkash_number',
        'bank_name',
        'bank_account',
        'payment_instructions',
        'default_due_date',
        'currency',
        'timezone',
        'auto_email_enabled',
        'reminder_day',
        'reminder_time',
    ];

    protected $casts = [
        'default_due_date' => 'integer',
        'auto_email_enabled' => 'boolean',
        'reminder_day' => 'integer',
        'reminder_time' => 'datetime:H:i',
    ];

    /**
     * Get the user that owns the settings
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the logo URL
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }

    /**
     * Check if auto email is enabled
     */
    public function isAutoEmailEnabled(): bool
    {
        return $this->auto_email_enabled ?? false;
    }
}
