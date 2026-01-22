<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToUser;

class Tenants extends Model
{
    use SoftDeletes, BelongsToUser;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'property_unit',
        'rent_amount',
        'due_date',
        'security_deposit',
        'deposit_returned',
        'lease_start',
        'lease_end',
        'status',
        // Document fields
        'nid_document',
        'photo',
        'agreement_document',
        'additional_documents',
    ];

    protected $casts = [
        'rent_amount' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'deposit_returned' => 'boolean',
        'lease_start' => 'date',
        'lease_end' => 'date',
        'due_date' => 'integer',
        // Document fields as JSON
        'nid_document' => 'array',
        'photo' => 'array',
        'agreement_document' => 'array',
        'additional_documents' => 'array',
    ];

    protected $appends = ['current_balance'];

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payments::class, 'tenant_id');
    }

    /**
     * Accessors
     */
    
    // ১. এই মাসে কত টাকা দিয়েছে?
    public function getPaidThisMonthAttribute()
    {
        return $this->payments()
                    ->where('rent_month', now()->startOfMonth()->format('Y-m-d'))
                    ->sum('amount');
    }

    // ২. এই মাসের স্ট্যাটাস কী?
    public function getPaymentStatusAttribute()
    {
        // First check if there's advance credit that can cover this month's rent
        if ($this->current_balance < 0) {
            // Has advance credit (negative balance means tenant paid extra)
            $advanceCredit = abs($this->current_balance);
            $paidThisMonth = $this->paid_this_month;
            
            // Total available = advance credit + any payment made this month
            $totalAvailable = $advanceCredit + $paidThisMonth;
            
            // If total available covers the rent
            if ($totalAvailable >= $this->rent_amount) {
                return 'Paid';
            } else if ($totalAvailable > 0) {
                return 'Partial';
            }
        }
        
        // Normal logic for tenants without advance
        $paid = $this->paid_this_month;
        $rent = $this->rent_amount;

        if ($paid >= $rent) return 'Paid';
        if ($paid > 0) return 'Partial';
        
        // যদি আজ Due Date পার হয়ে যায় এবং টাকা না দেয়
        if (now()->day > $this->due_date) return 'Late';
        
        return 'Unpaid';
    }

    // ৩. মোট বকেয়া (Total Outstanding)
    public function getTotalOutstandingAttribute()
    {
        if (!$this->lease_start) {
            return 0;
        }

        // লিজ শুরু থেকে এখন পর্যন্ত কত মাস হয়েছে?
        $monthsSinceLease = now()->diffInMonths($this->lease_start);
        
        // মোট ভাড়া হওয়ার কথা
        $totalRentDue = $monthsSinceLease * $this->rent_amount;
        
        // মোট দিয়েছে
        $totalPaid = $this->payments()->sum('amount');
        
        // বকেয়া = দেওয়ার কথা - দিয়েছে
        return max(0, $totalRentDue - $totalPaid);
    }

    // ৪. বর্তমান ব্যালেন্স (Current Balance - can be negative for advance)
    public function getCurrentBalanceAttribute()
    {
        // ১. যদি লিজ ডেট সেট না করা থাকে, তবে ব্যালেন্স ০
        if (!$this->lease_start) {
            return 0;
        }

        $leaseStart = \Carbon\Carbon::parse($this->lease_start);
        $now = now();

        // ২. যদি লিজ ভবিষ্যৎ ডেটে শুরু হয়
        if ($now->lt($leaseStart)) {
            return 0;
        }

        // ৩. মোট কত মাস হয়েছে (বর্তমান মাস সহ)
        // উদাহরণ: Oct 1 শুরু, আজ Nov 15 = 2 মাস (Oct, Nov)
        // startOfMonth() ব্যবহার করা হয়েছে যাতে দিনের পার্থক্যে মাস কম না দেখায়
        $monthsPassed = $leaseStart->copy()->startOfMonth()->diffInMonths($now->copy()->startOfMonth()) + 1;

        // ৪. মোট কত টাকা ভাড়া হওয়ার কথা
        $totalExpectedRent = $monthsPassed * $this->rent_amount;

        // ৫. মোট কত টাকা দিয়েছে
        $totalPaid = $this->payments()->sum('amount');

        // ৬. ব্যালেন্স ( পজিটিভ = বকেয়া, নেগেটিভ = এডভান্স )
        return $totalExpectedRent - $totalPaid;
    }

    /**
     * Document Accessors
     */
    
    // Get NID document URL
    public function getNidDocumentUrlAttribute()
    {
        return $this->nid_document['url'] ?? null;
    }

    // Get photo URL
    public function getPhotoUrlAttribute()
    {
        return $this->photo['url'] ?? null;
    }

    // Get agreement document URL
    public function getAgreementDocumentUrlAttribute()
    {
        return $this->agreement_document['url'] ?? null;
    }

    // Check if tenant has any documents
    public function getHasDocumentsAttribute()
    {
        return !empty($this->nid_document) || 
               !empty($this->photo) || 
               !empty($this->agreement_document) || 
               !empty($this->additional_documents);
    }

    // Check if tenant has all required documents
    public function getHasRequiredDocumentsAttribute()
    {
        return !empty($this->nid_document) && 
               !empty($this->photo) && 
               !empty($this->agreement_document);
    }
}

