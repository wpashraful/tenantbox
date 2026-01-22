<?php

namespace App\Services;

use App\Models\Payments;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ReceiptService
{
    /**
     * Generate PDF receipt for a payment
     *
     * @param Payments $payment
     * @return string|null PDF URL
     */
    public function generateReceipt(Payments $payment): ?string
    {
        try {
            // Load payment with tenant relationship
            $payment->load('tenant');
            
            // Generate PDF from Blade template
            $pdf = Pdf::loadView('pdf.receipt', ['payment' => $payment]);
            
            // Set PDF options
            $pdf->setPaper('a4', 'portrait');
            
            // Get PDF content
            $pdfContent = $pdf->output();
            
            // Generate filename
            $filename = 'receipt_' . $payment->receipt_number;
            
            // Save to temporary file
            $tempPath = storage_path("app/temp/{$filename}.pdf");
            
            // Create temp directory if it doesn't exist
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }
            
            file_put_contents($tempPath, $pdfContent);
            
            // Upload to Cloudinary
            $pdfUrl = $this->uploadToCloudinary($tempPath, $payment);
            
            // Clean up temp file
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
            
            // Update payment record with PDF URL
            $payment->pdf_url = $pdfUrl;
            $payment->save();
            
            return $pdfUrl;
            
        } catch (\Exception $e) {
            Log::error('Receipt PDF generation failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage()
            ]);
            
            return null;
        }
    }
    
    /**
     * Upload PDF to Cloudinary
     *
     * @param string $filePath
     * @param Payments $payment
     * @return string Cloudinary URL
     */
    protected function uploadToCloudinary(string $filePath, Payments $payment): string
    {
        // Get environment prefix
        $envPrefix = Str::slug(config('app.name', 'tenantbox')) . '_' . config('app.env', 'local');
        
        // Define folder path: tenantbox_local/receipts/user_1/tenant_2
        $folderPath = "{$envPrefix}/receipts/user_{$payment->tenant->user_id}/tenant_{$payment->tenant_id}";
        
        // Convert backslashes to forward slashes
        $folderPath = str_replace('\\', '/', $folderPath);
        
        // Filename
        $filename = 'receipt_' . $payment->receipt_number;
        
        // Upload to Cloudinary
        $result = cloudinary()->uploadApi()->upload($filePath, [
            'folder' => $folderPath,
            'public_id' => $filename,
            'resource_type' => 'raw', // For PDF files
        ]);
        
        return $result['secure_url'];
    }
    
    /**
     * Delete receipt PDF from Cloudinary
     *
     * @param string $publicId
     * @return bool
     */
    public function deleteReceipt(string $publicId): bool
    {
        try {
            cloudinary()->uploadApi()->destroy($publicId, [
                'resource_type' => 'raw'
            ]);
            return true;
        } catch (\Exception $e) {
            Log::error('Receipt PDF delete failed', [
                'public_id' => $publicId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
