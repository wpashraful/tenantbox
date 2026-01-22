<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f3f4f6;
        }
        .email-container {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: #f9fafb;
            border-left: 4px solid #4F46E5;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #6b7280;
        }
        .info-value {
            color: #1f2937;
            font-weight: 500;
        }
        .amount {
            font-size: 24px;
            color: #4F46E5;
            font-weight: bold;
        }
        .message-text {
            color: #4b5563;
            line-height: 1.8;
            margin: 15px 0;
        }
        .payment-instructions {
            background-color: #fef3c7;
            border: 1px solid #fbbf24;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .payment-instructions h3 {
            margin: 0 0 10px 0;
            color: #92400e;
            font-size: 16px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            background-color: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🏠 TenantBook</h1>
            <p>Rent Payment Reminder</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Dear {{ $tenant->name }},
            </div>
            
            <p class="message-text">
                This is a friendly reminder that your rent payment for <strong>{{ $currentMonth }} {{ $currentYear }}</strong> is due.
            </p>
            
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Property Unit:</span>
                    <span class="info-value">{{ $tenant->property_unit }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Rent Amount:</span>
                    <span class="info-value amount">${{ number_format($tenant->rent_amount, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Due Date:</span>
                    <span class="info-value">{{ $tenant->due_date }}{{ $tenant->due_date == 1 ? 'st' : ($tenant->due_date == 2 ? 'nd' : ($tenant->due_date == 3 ? 'rd' : 'th')) }} of each month</span>
                </div>
            </div>

            @if($tenant->user && $tenant->user->settings)
                @php
                    $settings = $tenant->user->settings;
                @endphp
                
                @if($settings->payment_instructions || $settings->bkash_number || $settings->bank_account)
                    <div class="payment-instructions">
                        <h3>💳 Payment Instructions:</h3>
                        
                        @if($settings->bkash_number)
                            <p><strong>bKash:</strong> {{ $settings->bkash_number }}</p>
                        @endif
                        
                        @if($settings->bank_name && $settings->bank_account)
                            <p><strong>Bank:</strong> {{ $settings->bank_name }}<br>
                            <strong>Account:</strong> {{ $settings->bank_account }}</p>
                        @endif
                        
                        @if($settings->payment_instructions)
                            <p>{{ $settings->payment_instructions }}</p>
                        @endif
                    </div>
                @endif
            @endif
            
            <p class="message-text">
                If you have already made the payment, please disregard this message. If you have any questions or concerns, please feel free to contact us.
            </p>
            
            <p class="message-text">
                Thank you for your prompt attention to this matter.
            </p>
            
            <p class="message-text" style="margin-top: 30px;">
                Best regards,<br>
                @if($tenant->user && $tenant->user->settings && $tenant->user->settings->company_name)
                    <strong>{{ $tenant->user->settings->company_name }}</strong>
                @else
                    <strong>{{ $tenant->user->name ?? 'Property Management' }}</strong>
                @endif
            </p>
        </div>
        
        <div class="footer">
            <p>This is an automated reminder from TenantBook Property Management System.</p>
            <p>Please do not reply to this email.</p>
            @if($tenant->user && $tenant->user->settings && $tenant->user->settings->email)
                <p>For inquiries, contact: {{ $tenant->user->settings->email }}</p>
            @endif
        </div>
    </div>
</body>
</html>
