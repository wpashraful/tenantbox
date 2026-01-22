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
        }

        .header {
            background-color: #4F46E5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }

        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }

        .message {
            white-space: pre-wrap;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #4F46E5;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding: 20px;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1 style="margin: 0;">TenantBook</h1>
        <p style="margin: 5px 0 0 0;">Property Management</p>
    </div>

    <div class="content">
        <div class="message">
            {{ $customMessage }}
        </div>
    </div>

    <div class="footer">
        <p>This is an automated message from your property management system.</p>
        <p>Please do not reply to this email.</p>
    </div>
</body>

</html>
