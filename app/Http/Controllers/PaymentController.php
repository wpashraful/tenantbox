<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Models\Tenants;
use App\Services\ReceiptService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    protected $receiptService;
    
    public function __construct(ReceiptService $receiptService)
    {
        $this->receiptService = $receiptService;
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Global scope ensures tenant belongs to authenticated user
        $tenant = Tenants::findOrFail($validated['tenant_id']);

        // Set rent_month to the current month (not the payment date's month)
        // This ensures the payment shows in the current month's rent roll
        $validated['rent_month'] = Carbon::now()->startOfMonth()->format('Y-m-d');
        $validated['status'] = 'completed';

        $payment = Payments::create($validated);

        // Generate PDF receipt
        $this->receiptService->generateReceipt($payment);

        return redirect()->back()->with('success', 'Payment recorded successfully');
    }

    public function update(Request $request, $id)
    {
        // Global scope ensures payment belongs to authenticated user
        $payment = Payments::findOrFail($id);
        
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $payment->update($validated);

        return redirect()->back()->with('success', 'Payment updated successfully');
    }
}
