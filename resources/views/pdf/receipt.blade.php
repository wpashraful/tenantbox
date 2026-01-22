<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $payment->receipt_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            background: #3b82f6;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }
        
        .header h1 {
            font-size: 28px;
            color: #1f2937;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .receipt-number {
            font-size: 12px;
            color: #6b7280;
            font-family: 'Courier New', monospace;
        }
        
        .amount-box {
            background: #f3f4f6;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            margin: 30px 0;
        }
        
        .amount-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .amount {
            font-size: 36px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }
        
        .status-badge {
            display: inline-block;
            background: #10b981;
            color: #fff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .details-section {
            margin: 30px 0;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #6b7280;
            font-size: 13px;
        }
        
        .detail-value {
            font-weight: 600;
            color: #1f2937;
            text-align: right;
        }
        
        .divider {
            height: 2px;
            background: #e5e7eb;
            margin: 20px 0;
        }
        
        .summary-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 12px;
            color: #6b7280;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0 0;
            border-top: 2px solid #d1d5db;
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px dashed #e5e7eb;
            color: #6b7280;
            font-size: 11px;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 50px;
            padding-top: 10px;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">TB</div>
            <h1>Rent Receipt</h1>
            <p class="receipt-number">#{{ $payment->receipt_number ?? 'PENDING' }}</p>
        </div>

        <!-- Amount Box -->
        <div class="amount-box">
            <div class="amount-label">Amount Paid</div>
            <div class="amount">{{ config('app.currency', '$') }}{{ number_format($payment->amount, 2) }}</div>
            <span class="status-badge">✓ Paid Successfully</span>
        </div>

        <!-- Payment Details -->
        <div class="details-section">
            <div class="detail-row">
                <span class="detail-label">Tenant Name</span>
                <span class="detail-value">{{ $payment->tenant->name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Unit / Property</span>
                <span class="detail-value">Unit {{ $payment->tenant->property_unit ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tenant Phone</span>
                <span class="detail-value">{{ $payment->tenant->phone ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Transaction Details -->
        <div class="details-section">
            <div class="detail-row">
                <span class="detail-label">Payment Date</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Rent Month</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($payment->rent_month)->format('F Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Method</span>
                <span class="detail-value">{{ ucfirst($payment->payment_method ?? 'Cash') }}</span>
            </div>
            @if($payment->notes)
            <div class="detail-row">
                <span class="detail-label">Notes</span>
                <span class="detail-value">{{ $payment->notes }}</span>
            </div>
            @endif
        </div>

        <!-- Summary -->
        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal</span>
                <span>{{ config('app.currency', '$') }}{{ number_format($payment->amount, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Tax / Fees</span>
                <span>{{ config('app.currency', '$') }}0.00</span>
            </div>
            <div class="summary-total">
                <span>Total Paid</span>
                <span>{{ config('app.currency', '$') }}{{ number_format($payment->amount, 2) }}</span>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">
                    Landlord Signature
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    Tenant Signature
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for your payment!</strong></p>
            <p>This is a computer-generated receipt and is valid without signature.</p>
            <p>Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
            <p style="margin-top: 15px; font-size: 10px;">
                {{ config('app.name', 'TenantBox') }} | Rent Management System
            </p>
        </div>
    </div>
</body>
</html>
