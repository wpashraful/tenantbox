<?php

namespace App\Imports;

use App\Models\Payments;
use App\Models\Tenants;
use App\Helpers\DateParser;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;

class PaymentImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    private $errors = [];
    private $imported = 0;
    private $skipped = 0;
    
    /**
     * Transform each row into a Payment model
     */
    public function model(array $row)
    {
        try {
            // Find tenant by email
            $tenant = Tenants::where('user_id', auth()->id())
                ->where('email', $row['tenant_email'])
                ->first();
            
            if (!$tenant) {
                throw new \Exception("Tenant not found with email: {$row['tenant_email']}");
            }
            
            // Parse dates using our flexible DateParser
            $paymentDate = DateParser::parse($row['payment_date'] ?? null);
            $rentMonth = DateParser::parse($row['rent_month'] ?? null);
            
            // Check for duplicate payment
            $existingPayment = Payments::where('tenant_id', $tenant->id)
                ->where('rent_month', $rentMonth)
                ->where('amount', $row['amount'])
                ->first();
            
            if ($existingPayment) {
                $this->skipped++;
                return null; // Skip duplicate
            }
            
            $this->imported++;
            
            return new Payments([
                'tenant_id' => $tenant->id,
                'amount' => $row['amount'],
                'payment_date' => $paymentDate,
                'rent_month' => $rentMonth,
                'payment_method' => $row['payment_method'] ?? null,
                'status' => $row['status'] ?? 'completed',
                'notes' => $row['notes'] ?? null,
            ]);
            
        } catch (\Exception $e) {
            // Log the error but don't stop the import
            \Log::error('Payment import error: ' . $e->getMessage(), ['row' => $row]);
            throw $e; // Re-throw to trigger validation failure
        }
    }
    
    /**
     * Define validation rules
     */
    public function rules(): array
    {
        return [
            'tenant_email' => 'required|email',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required',
            'rent_month' => 'required',
            'payment_method' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,completed,failed',
            'notes' => 'nullable|string',
        ];
    }
    
    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'tenant_email.required' => 'Tenant email is required',
            'tenant_email.email' => 'Invalid email format',
            'amount.required' => 'Payment amount is required',
            'amount.numeric' => 'Payment amount must be a number',
            'amount.min' => 'Payment amount must be greater than 0',
            'payment_date.required' => 'Payment date is required',
            'rent_month.required' => 'Rent month is required',
        ];
    }
    
    /**
     * Handle validation failures
     */
    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->errors[] = [
                'row' => $failure->row(),
                'field' => $failure->attribute(),
                'message' => implode(', ', $failure->errors()),
                'value' => $failure->values()[$failure->attribute()] ?? '',
            ];
        }
    }
    
    /**
     * Get import errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Get import statistics
     */
    public function getStats(): array
    {
        return [
            'imported' => $this->imported,
            'skipped' => $this->skipped + count($this->errors),
        ];
    }
}
