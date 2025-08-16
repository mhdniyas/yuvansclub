<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Membership Fee Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f59e0b; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 20px; border-radius: 0 0 8px 8px; }
        .fee-item { background: white; padding: 15px; margin: 10px 0; border-radius: 6px; border-left: 4px solid #f59e0b; }
        .total { background: #fef3c7; padding: 15px; border-radius: 6px; font-weight: bold; text-align: center; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Membership Fee Reminder</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $member->name }},</p>
        
        <p>This is a friendly reminder that you have pending membership fees. Please review the details below:</p>
        
        @foreach($pendingFees as $fee)
            <div class="fee-item">
                <strong>{{ DateTime::createFromFormat('!m', $fee->month)->format('F') }} {{ $fee->year }}</strong><br>
                Amount: ₹{{ number_format($fee->amount, 2) }}<br>
                Status: <span style="color: #dc2626;">{{ ucfirst($fee->status) }}</span>
            </div>
        @endforeach
        
        <div class="total">
            Total Pending Amount: ₹{{ number_format($pendingFees->sum('amount'), 2) }}
        </div>
        
        <p>Please make the payment at your earliest convenience to continue enjoying your club membership benefits.</p>
        
        <p>If you have any questions or need assistance, please contact the club administration.</p>
        
        <p>Thank you for your attention to this matter.</p>
        
        <p>Best regards,<br>Yuvans Club Management</p>
    </div>
    
    <div class="footer">
        <p>This is an automated reminder from Yuvans Club Management System.</p>
    </div>
</body>
</html>