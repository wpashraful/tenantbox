<?php

namespace App\Imports;

use App\Models\Tenants;
use App\Helpers\DateParser;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Collection;

class TenantImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    private $errors = [];
    private $imported = 0;
    private $updated = 0;
    
    /**
     * Transform each row into a Tenant model
     */
    public function model(array $row)
    {
        try {
            // Parse dates using our flexible DateParser
            $leaseStart = DateParser::parse($row['lease_start'] ?? null);
            $leaseEnd = DateParser::parse($row['lease_end'] ?? null);
            
            // Find existing tenant by email
            $tenant = Tenants::where('user_id', auth()->id())
                ->where('email', $row['email'])
                ->first();
            
            $data = [
                'user_id' => auth()->id(),
                'name' => $row['name'],
                'email' => $row['email'],
                'phone' => $row['phone'] ?? null,
                'property_unit' => $row['property_unit'],
                'rent_amount' => $row['rent_amount'],
                'due_date' => $row['due_date'] ?? 1,
                'security_deposit' => $row['security_deposit'] ?? 0,
                'lease_start' => $leaseStart,
                'lease_end' => $leaseEnd,
                'status' => $row['status'] ?? 'active',
            ];
            
            if ($tenant) {
                // Update existing tenant
                $tenant->update($data);
                $this->updated++;
                return null; // Don't create new model
            } else {
                // Create new tenant
                $this->imported++;
                return new Tenants($data);
            }
            
        } catch (\Exception $e) {
            // Log the error but don't stop the import
            \Log::error('Tenant import error: ' . $e->getMessage(), ['row' => $row]);
            throw $e; // Re-throw to trigger validation failure
        }
    }
    
    /**
     * Define validation rules
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'property_unit' => 'required|string|max:50',
            'rent_amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|integer|min:1|max:31',
            'security_deposit' => 'nullable|numeric|min:0',
            'lease_start' => 'required',
            'lease_end' => 'required',
            'status' => 'nullable|in:active,inactive',
        ];
    }
    
    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'name.required' => 'Tenant name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Invalid email format',
            'property_unit.required' => 'Property unit is required',
            'rent_amount.required' => 'Rent amount is required',
            'rent_amount.numeric' => 'Rent amount must be a number',
            'lease_start.required' => 'Lease start date is required',
            'lease_end.required' => 'Lease end date is required',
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
            'updated' => $this->updated,
            'skipped' => count($this->errors),
        ];
    }
}
