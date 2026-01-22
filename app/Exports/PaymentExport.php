<?php

namespace App\Exports;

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

class PaymentExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithEvents
{
    protected $startDate;
    protected $endDate;
    protected $reportPeriod;

    /**
     * Constructor to accept date filters
     */
    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        
        // Calculate report period for display
        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            
            // If same month, show month name
            if ($start->isSameMonth($end)) {
                $this->reportPeriod = $start->format('F Y');
            } else {
                $this->reportPeriod = $start->format('M Y') . ' - ' . $end->format('M Y');
            }
        }
    }

    /**
     * Get the collection of payments for the authenticated user's tenants
     */
    public function collection()
    {
        $query = Payments::whereHas('tenant', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->with('tenant');

        // Apply date filters if provided
        if ($this->startDate) {
            $query->where('rent_month', '>=', $this->startDate);
        }
        
        if ($this->endDate) {
            $query->where('rent_month', '<=', $this->endDate);
        }

        return $query->orderBy('payment_date', 'desc')->get();
    }
    
    /**
     * Define the column headings
     */
    public function headings(): array
    {
        return [
            'Payment ID',
            'Receipt Number',
            'Tenant Name',
            'Tenant Email',
            'Property Unit',
            'Amount',
            'Payment Date',
            'Rent Month',
            'Payment Method',
            'Status',
            'Notes',
        ];
    }
    
    /**
     * Map each payment to an array of values
     */
    public function map($payment): array
    {
        return [
            $payment->id,
            $payment->receipt_number,
            $payment->tenant->name,
            $payment->tenant->email,
            $payment->tenant->property_unit,
            $payment->amount,
            $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '',
            $payment->rent_month ? $payment->rent_month->format('Y-m-d') : '',
            $payment->payment_method ?? '',
            $payment->status,
            $payment->notes ?? '',
        ];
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
        if ($this->reportPeriod) {
            return 'Payments ' . $this->reportPeriod;
        }
        return 'All Payments';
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
                
                $title = $this->reportPeriod 
                    ? 'Payment Report - ' . $this->reportPeriod
                    : 'Payment Report - All Time';
                
                $title .= ' (Generated: ' . now()->format('d M Y, h:i A') . ')';
                
                $event->sheet->setCellValue('A1', $title);
                
                // Merge cells for title (A1 to K1 - 11 columns)
                $event->sheet->mergeCells('A1:K1');
                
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
