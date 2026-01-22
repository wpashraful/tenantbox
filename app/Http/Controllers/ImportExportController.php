<?php

namespace App\Http\Controllers;

use App\Exports\TenantExport;
use App\Exports\PaymentExport;
use App\Imports\TenantImport;
use App\Imports\PaymentImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Inertia\Inertia;

class ImportExportController extends Controller
{
    /**
     * Export tenants to Excel
     */
    public function exportTenants(Request $request)
    {
        // Get filter parameters
        $filterType = $request->get('filter_type', 'all');
        $startDate = null;
        $endDate = null;
        $filenameSuffix = now()->format('Y-m-d');

        // Calculate date range based on filter type
        switch ($filterType) {
            case 'current_month':
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
                $filenameSuffix = now()->format('Y-m');
                break;
            
            case 'specific_month':
                if ($request->has('month')) {
                    $date = \Carbon\Carbon::parse($request->get('month'));
                    $startDate = $date->startOfMonth()->format('Y-m-d');
                    $endDate = $date->endOfMonth()->format('Y-m-d');
                    $filenameSuffix = $date->format('Y-m');
                }
                break;
            
            case 'ytd':
                if ($request->has('year')) {
                    $year = $request->get('year');
                    $startDate = "$year-01-01";
                    $endDate = now()->format('Y-m-d');
                    $filenameSuffix = "YTD-$year";
                } else {
                    $startDate = now()->startOfYear()->format('Y-m-d');
                    $endDate = now()->format('Y-m-d');
                    $filenameSuffix = 'YTD-' . now()->format('Y');
                }
                break;
            
            case 'custom':
                if ($request->has('start_date') && $request->has('end_date')) {
                    $startDate = $request->get('start_date');
                    $endDate = $request->get('end_date');
                    $filenameSuffix = $startDate . '_to_' . $endDate;
                }
                break;
            
            case 'all':
            default:
                // No date filtering
                $filenameSuffix = 'all_' . now()->format('Y-m-d');
                break;
        }
        
        $filename = 'tenants_' . $filenameSuffix . '.xlsx';
        
        return Excel::download(new TenantExport($startDate, $endDate), $filename);
    }
    
    /**
     * Export payments to Excel
     */
    public function exportPayments(Request $request)
    {
        // Get filter parameters
        $filterType = $request->get('filter_type', 'all');
        $startDate = null;
        $endDate = null;
        $filenameSuffix = now()->format('Y-m-d');

        // Calculate date range based on filter type
        switch ($filterType) {
            case 'current_month':
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
                $filenameSuffix = now()->format('Y-m');
                break;
            
            case 'specific_month':
                if ($request->has('month')) {
                    $date = \Carbon\Carbon::parse($request->get('month'));
                    $startDate = $date->startOfMonth()->format('Y-m-d');
                    $endDate = $date->endOfMonth()->format('Y-m-d');
                    $filenameSuffix = $date->format('Y-m');
                }
                break;
            
            case 'ytd':
                if ($request->has('year')) {
                    $year = $request->get('year');
                    $startDate = "$year-01-01";
                    $endDate = now()->format('Y-m-d');
                    $filenameSuffix = "YTD-$year";
                } else {
                    $startDate = now()->startOfYear()->format('Y-m-d');
                    $endDate = now()->format('Y-m-d');
                    $filenameSuffix = 'YTD-' . now()->format('Y');
                }
                break;
            
            case 'custom':
                if ($request->has('start_date') && $request->has('end_date')) {
                    $startDate = $request->get('start_date');
                    $endDate = $request->get('end_date');
                    $filenameSuffix = $startDate . '_to_' . $endDate;
                }
                break;
            
            case 'all':
            default:
                // No date filtering
                $filenameSuffix = 'all_' . now()->format('Y-m-d');
                break;
        }
        
        $filename = 'payments_' . $filenameSuffix . '.xlsx';
        
        return Excel::download(new PaymentExport($startDate, $endDate), $filename);
    }
    
    /**
     * Import tenants from Excel
     */
    public function importTenants(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
        ]);
        
        try {
            $import = new TenantImport();
            Excel::import($import, $request->file('file'));
            
            $stats = $import->getStats();
            $errors = $import->getErrors();
            
            if (count($errors) > 0) {
                return redirect()->back()->with([
                    'success' => true,
                    'message' => "Import completed with some errors. {$stats['imported']} new tenants imported, {$stats['updated']} updated, {$stats['skipped']} skipped.",
                    'import_errors' => $errors,
                    'import_stats' => $stats,
                ]);
            }
            
            return redirect()->back()->with('success', "Successfully imported {$stats['imported']} tenants and updated {$stats['updated']} existing tenants.");
            
        } catch (\Exception $e) {
            \Log::error('Tenant import failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Import payments from Excel
     */
    public function importPayments(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
        ]);
        
        try {
            $import = new PaymentImport();
            Excel::import($import, $request->file('file'));
            
            $stats = $import->getStats();
            $errors = $import->getErrors();
            
            if (count($errors) > 0) {
                return redirect()->back()->with([
                    'success' => true,
                    'message' => "Import completed with some errors. {$stats['imported']} payments imported, {$stats['skipped']} skipped.",
                    'import_errors' => $errors,
                    'import_stats' => $stats,
                ]);
            }
            
            return redirect()->back()->with('success', "Successfully imported {$stats['imported']} payments.");
            
        } catch (\Exception $e) {
            \Log::error('Payment import failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Download tenant import template
     */
    public function downloadTenantTemplate()
    {
        $headers = [
            'name',
            'email',
            'phone',
            'property_unit',
            'rent_amount',
            'due_date',
            'security_deposit',
            'lease_start',
            'lease_end',
            'status',
        ];
        
        $sampleData = [
            'John Doe',
            'john@example.com',
            '+1234567890',
            'Apt 101',
            '1500',
            '5',
            '3000',
            '2024-01-01',
            '2025-01-01',
            'active',
        ];
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Add headers
        $sheet->fromArray([$headers], null, 'A1');
        
        // Add sample data
        $sheet->fromArray([$sampleData], null, 'A2');
        
        // Style the header row
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2E8F0']
            ],
        ]);
        
        // Auto-size columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Add instructions sheet
        $instructionsSheet = $spreadsheet->createSheet();
        $instructionsSheet->setTitle('Instructions');
        $instructionsSheet->setCellValue('A1', 'Tenant Import Template - Instructions');
        $instructionsSheet->setCellValue('A3', 'Required Fields:');
        $instructionsSheet->setCellValue('A4', '- name: Tenant full name');
        $instructionsSheet->setCellValue('A5', '- email: Valid email address');
        $instructionsSheet->setCellValue('A6', '- property_unit: Unit/apartment number');
        $instructionsSheet->setCellValue('A7', '- rent_amount: Monthly rent (number)');
        $instructionsSheet->setCellValue('A8', '- lease_start: Start date (YYYY-MM-DD or DD/MM/YYYY or Excel date)');
        $instructionsSheet->setCellValue('A9', '- lease_end: End date (YYYY-MM-DD or DD/MM/YYYY or Excel date)');
        $instructionsSheet->setCellValue('A11', 'Optional Fields:');
        $instructionsSheet->setCellValue('A12', '- phone: Contact number');
        $instructionsSheet->setCellValue('A13', '- due_date: Day of month (1-31), default is 1');
        $instructionsSheet->setCellValue('A14', '- security_deposit: Deposit amount, default is 0');
        $instructionsSheet->setCellValue('A15', '- status: active or inactive, default is active');
        $instructionsSheet->setCellValue('A17', 'Date Formats Supported:');
        $instructionsSheet->setCellValue('A18', '- YYYY-MM-DD (2024-01-15)');
        $instructionsSheet->setCellValue('A19', '- DD/MM/YYYY (15/01/2024)');
        $instructionsSheet->setCellValue('A20', '- MM/DD/YYYY (01/15/2024)');
        $instructionsSheet->setCellValue('A21', '- Excel serial numbers (automatic)');
        
        $instructionsSheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $instructionsSheet->getStyle('A3')->getFont()->setBold(true);
        $instructionsSheet->getStyle('A11')->getFont()->setBold(true);
        $instructionsSheet->getStyle('A17')->getFont()->setBold(true);
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $filename = 'tenant_import_template.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);
        
        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }
    
    /**
     * Download payment import template
     */
    public function downloadPaymentTemplate()
    {
        $headers = [
            'tenant_email',
            'amount',
            'payment_date',
            'rent_month',
            'payment_method',
            'status',
            'notes',
        ];
        
        $sampleData = [
            'john@example.com',
            '1500',
            '2024-01-15',
            '2024-01-01',
            'Bank Transfer',
            'completed',
            'January rent payment',
        ];
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Add headers
        $sheet->fromArray([$headers], null, 'A1');
        
        // Add sample data
        $sheet->fromArray([$sampleData], null, 'A2');
        
        // Style the header row
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2E8F0']
            ],
        ]);
        
        // Auto-size columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Add instructions sheet
        $instructionsSheet = $spreadsheet->createSheet();
        $instructionsSheet->setTitle('Instructions');
        $instructionsSheet->setCellValue('A1', 'Payment Import Template - Instructions');
        $instructionsSheet->setCellValue('A3', 'Required Fields:');
        $instructionsSheet->setCellValue('A4', '- tenant_email: Email of existing tenant');
        $instructionsSheet->setCellValue('A5', '- amount: Payment amount (number)');
        $instructionsSheet->setCellValue('A6', '- payment_date: Date payment was made');
        $instructionsSheet->setCellValue('A7', '- rent_month: Month this payment is for (use 1st of month)');
        $instructionsSheet->setCellValue('A9', 'Optional Fields:');
        $instructionsSheet->setCellValue('A10', '- payment_method: e.g., Cash, Bank Transfer, Check');
        $instructionsSheet->setCellValue('A11', '- status: completed, pending, or failed (default: completed)');
        $instructionsSheet->setCellValue('A12', '- notes: Any additional notes');
        $instructionsSheet->setCellValue('A14', 'Date Formats Supported:');
        $instructionsSheet->setCellValue('A15', '- YYYY-MM-DD (2024-01-15)');
        $instructionsSheet->setCellValue('A16', '- DD/MM/YYYY (15/01/2024)');
        $instructionsSheet->setCellValue('A17', '- MM/DD/YYYY (01/15/2024)');
        $instructionsSheet->setCellValue('A18', '- Excel serial numbers (automatic)');
        
        $instructionsSheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $instructionsSheet->getStyle('A3')->getFont()->setBold(true);
        $instructionsSheet->getStyle('A9')->getFont()->setBold(true);
        $instructionsSheet->getStyle('A14')->getFont()->setBold(true);
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $filename = 'payment_import_template.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);
        
        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }
}
