<?php

namespace App\Exports;

use App\Models\Tenants;
use App\Models\Payments;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class TenantExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithEvents
{
    protected $startDate;
    protected $endDate;
    protected $reportMonth;

    /**
     * Constructor to accept date filters
     */
    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        
        // Calculate report month from startDate
        if ($startDate) {
            $this->reportMonth = Carbon::parse($startDate);
        }
    }

    /**
     * Get the collection of tenants for the authenticated user
     * Using eager loading to avoid N+1 queries
     */
    public function collection()
    {
        $query = Tenants::where('user_id', auth()->id())
            ->with(['payments']); // Eager load all payments

        // Apply date filters if provided - filter by lease dates
        if ($this->startDate && $this->endDate) {
            $query->where(function($q) {
                // Include tenants whose lease overlaps with the date range
                $q->where(function($subQ) {
                    $subQ->where('lease_start', '<=', $this->endDate)
                         ->where('lease_end', '>=', $this->startDate);
                })
                // Or tenants with active leases (no end date)
                ->orWhere(function($subQ) {
                    $subQ->where('lease_start', '<=', $this->endDate)
                         ->whereNull('lease_end');
                });
            });
        }

        return $query->orderBy('property_unit')->get();
    }
    
    /**
     * Define the column headings
     */
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Property Unit',
            'Rent Amount',
            'Due Date',
            'Security Deposit',
            'Lease Start',
            'Lease End',
            'Status',
            'Previous Dues',
            'Month\'s Rent',
            'Total Payable',
            'Payment Status',
            'Report Month',
        ];
    }
    
    /**
     * Map each tenant to an array of values
     */
    public function map($tenant): array
    {
        // Calculate previous dues (balance before selected month)
        $previousDues = $this->calculatePreviousDues($tenant);
        
        // Month's rent is the tenant's rent amount
        $monthRent = $tenant->rent_amount;
        
        // Total payable
        $totalPayable = $previousDues + $monthRent;
        
        // Context-aware payment status
        $paymentStatus = $this->calculatePaymentStatus($tenant);
        
        // Report month display
        $reportMonthDisplay = $this->reportMonth 
            ? $this->reportMonth->format('F Y') 
            : 'All Time';
        
        return [
            $tenant->id,
            $tenant->name,
            $tenant->email,
            $tenant->phone,
            $tenant->property_unit,
            $tenant->rent_amount,
            $tenant->due_date,
            $tenant->security_deposit ?? 0,
            $tenant->lease_start ? $tenant->lease_start->format('Y-m-d') : '',
            $tenant->lease_end ? $tenant->lease_end->format('Y-m-d') : '',
            $tenant->status,
            $previousDues,
            $monthRent,
            $totalPayable,
            $paymentStatus,
            $reportMonthDisplay,
        ];
    }
    
    /**
     * Calculate previous dues using eager loaded payments (no DB queries)
     */
    private function calculatePreviousDues($tenant)
    {
        if (!$this->reportMonth) {
            // For "All Time" export, return current balance
            return max(0, $tenant->current_balance);
        }
        
        if (!$tenant->lease_start) {
            return 0;
        }
        
        $leaseStart = Carbon::parse($tenant->lease_start);
        $reportMonth = $this->reportMonth->copy()->startOfMonth();
        
        // If report month is before or same as lease start, no previous dues
        if ($reportMonth->lessThanOrEqualTo($leaseStart->copy()->startOfMonth())) {
            return 0;
        }
        
        // Calculate total paid before the report month (using eager loaded collection)
        $paidBefore = $tenant->payments
            ->where('rent_month', '<', $reportMonth->format('Y-m-d'))
            ->sum('amount');
        
        // Calculate expected rent from lease start to month before report month
        // Using simple calculation: count months * rent_amount
        // Note: This assumes rent_amount hasn't changed. For variable rent, use invoices table.
        $monthsBeforeReport = $leaseStart->copy()->startOfMonth()
            ->diffInMonths($reportMonth) ;
        
        $expectedRentBefore = $monthsBeforeReport * $tenant->rent_amount;
        
        // Previous dues = expected - paid
        return max(0, $expectedRentBefore - $paidBefore);
    }
    
    /**
     * Calculate context-aware payment status
     */
    private function calculatePaymentStatus($tenant)
    {
        if (!$this->reportMonth) {
            // For "All Time" export, use current payment status
            return $tenant->payment_status;
        }
        
        $now = Carbon::now();
        $reportMonth = $this->reportMonth->copy()->startOfMonth();
        
        // Future month - status is "Upcoming"
        if ($reportMonth->isAfter($now->copy()->startOfMonth())) {
            return 'Upcoming';
        }
        
        // Check payment for this specific month (using eager loaded collection)
        $paymentsForMonth = $tenant->payments
            ->where('rent_month', $reportMonth->format('Y-m-d'));
        
        $totalPaidForMonth = $paymentsForMonth->sum('amount');
        
        if ($totalPaidForMonth == 0) {
            // No payment for this month
            // Past month = Late, Current month = check due date
            if ($reportMonth->isBefore($now->copy()->startOfMonth())) {
                return 'Late';
            }
            
            // Current month - check if past due date
            $dueDate = $reportMonth->copy()->day(min($tenant->due_date, $reportMonth->daysInMonth));
            return $now->isAfter($dueDate) ? 'Late' : 'Unpaid';
        }
        
        // Has payment - check if full or partial
        if ($totalPaidForMonth >= $tenant->rent_amount) {
            return 'Paid';
        }
        
        return 'Partial';
    }
    
    /**
     * Apply styles to the worksheet
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the header row (now row 2 because of title)
            2 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2E8F0']
                ],
            ],
        ];
    }
    
    /**
     * Set worksheet title
     */
    public function title(): string
    {
        if ($this->reportMonth) {
            return 'Report ' . $this->reportMonth->format('M Y');
        }
        return 'All Tenants';
    }
    
    /**
     * Register events to add title header row
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Insert title row at top
                $event->sheet->getDelegate()->insertNewRowBefore(1, 1);
                
                $title = $this->reportMonth 
                    ? 'Tenant Report - ' . $this->reportMonth->format('F Y')
                    : 'Tenant Report - All Time';
                
                $title .= ' (Generated: ' . now()->format('d M Y, h:i A') . ')';
                
                $event->sheet->setCellValue('A1', $title);
                
                // Merge cells for title (A1 to P1 - 16 columns)
                $event->sheet->mergeCells('A1:P1');
                
                // Style title row
                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'color' => ['rgb' => '1F2937']
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'E0E7FF']
                    ],
                ]);
                
                $event->sheet->getRowDimension(1)->setRowHeight(30);
            },
        ];
    }
}
