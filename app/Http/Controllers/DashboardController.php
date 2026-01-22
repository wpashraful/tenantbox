<?php

namespace App\Http\Controllers;

use App\Models\Tenants;
use App\Models\Payments;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ১. মাস এবং ডেট রেঞ্জ ঠিক করা
        try {
            $monthInput = $request->input('month', Carbon::now()->format('Y-m'));
            $targetDate = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (\Exception $e) {
            $targetDate = Carbon::now()->startOfMonth();
        }
        
        // মাসের শেষ তারিখ বের করা (ফিল্টারিংয়ের জন্য জরুরি)
        $endOfMonth = $targetDate->copy()->endOfMonth();
        $currentMonth = $targetDate->format('Y-m-d');
        
        
        // ২. টেন্যান্ট কুয়েরি (Simplified with Global Scope)
        // Global scope automatically filters by user_id, no need for manual filtering
        $tenants = Tenants::with(['payments' => function ($query) use ($currentMonth) {
            $query->whereDate('rent_month', $currentMonth);
        }])
        // ✅ লজিক ১: টেন্যান্টের লিজ কি এই মাসের আগে বা এই মাসের মধ্যে শুরু হয়েছে?
        ->whereDate('lease_start', '<=', $endOfMonth)
        
        // ✅ লজিক ২: টেন্যান্ট কি এই মাসের আগেই বাসা ছেড়ে দিয়েছে?
        ->where(function($q) use ($targetDate) {
            $q->whereNull('lease_end') // এখনো আছে
              ->orWhereDate('lease_end', '>=', $targetDate); // অথবা এই মাসেও ছিল
        })
        ->get();


        // Calculate rent status for each tenant
        $rentStatus = $tenants->map(function ($tenant) use ($currentMonth, $targetDate) {
            // Sum all payments for this month
            $monthPaymentTotal = $tenant->payments->sum('amount');
            $hasPayment = $tenant->payments->count() > 0;
            
            $lastPayment = Payments::where('tenant_id', $tenant->id)
                ->orderBy('payment_date', 'desc')
                ->first();

            // Determine what day to compare against for "late" status
            // If viewing current month, use today's day
            // If viewing past month, use end of month
            // If viewing future month, use 0 (nothing is late yet)
            $now = Carbon::now();
            $isCurrentMonth = $targetDate->isSameMonth($now);
            $isFutureMonth = $targetDate->isFuture();
            
            if ($isFutureMonth) {
                // Future month - nothing is late yet
                $dayToCompare = 0;
            } elseif ($isCurrentMonth) {
                // Current month - use today's day
                $dayToCompare = $now->day;
            } else {
                // Past month - use end of month
                $dayToCompare = $targetDate->copy()->endOfMonth()->day;
            }

            // Determine status based on payment amount vs rent amount
            if ($monthPaymentTotal >= $tenant->rent_amount) {
                // Fully paid or overpaid
                $status = 'paid';
            } elseif ($monthPaymentTotal > 0) {
                // Partial payment (some money paid but not full rent)
                $status = 'partial';
            } elseif ($dayToCompare > $tenant->due_date) {
                // No payment (or partial) and past due date
                $status = 'late';
            } else {
                // No payment but still before due date
                $status = 'unpaid';
            }

            return [
                'tenant' => $tenant,
                'status' => $status,
                'lastPaymentDate' => $lastPayment?->payment_date,
                'payment' => $hasPayment ? (object)['amount' => $monthPaymentTotal] : null,
                'currentBalance' => $tenant->current_balance,
            ];
        });

        // Calculate statistics
        $totalRent = $tenants->sum('rent_amount');
        
        // Collected: Total amount paid this month (regardless of whether it covers full rent)
        $collected = $rentStatus->sum(fn($r) => $r['payment']?->amount ?? 0);
        
        // Pending: anyone who hasn't fully paid (unpaid, partial, late)
        $pendingCount = $rentStatus->filter(fn($r) => $r['status'] !== 'paid')->count();
        $pendingAmount = $rentStatus->filter(fn($r) => $r['status'] !== 'paid')
            ->sum(function($r) {
                $paidAmount = $r['payment']?->amount ?? 0;
                return $r['tenant']->rent_amount - $paidAmount;
            });
        
        // Overdue: only late status (past due date and not fully paid)
        $overdueCount = $rentStatus->filter(fn($r) => $r['status'] === 'late')->count();
        $overdueAmount = $rentStatus->filter(fn($r) => $r['status'] === 'late')
            ->sum(function($r) {
                $paidAmount = $r['payment']?->amount ?? 0;
                return $r['tenant']->rent_amount - $paidAmount;
            });

        $stats = [
            'totalRent' => $totalRent,
            'collected' => $collected,
            'pendingCount' => $pendingCount,
            'pendingAmount' => $pendingAmount,
            'overdueCount' => $overdueCount,
            'overdueAmount' => $overdueAmount,
        ];

        return Inertia::render('Dashboard', [
            'tenants' => $tenants,
            'rentStatus' => $rentStatus,
            'stats' => $stats,
            'currentMonth' => $targetDate->format('Y-m'),
            'filters' => [
                'month' => $targetDate->format('Y-m'),
            ],
            'user' => [
                'name' => auth()->user()->name ?? 'Landlord',
                'initials' => $this->getInitials(auth()->user()->name ?? 'Landlord')
            ]
        ]);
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
