<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $announcement->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3b82f6; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 20px; border-radius: 0 0 8px 8px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-bottom: 10px; }
        .urgent { background: #fee2e2; color: #dc2626; }
        .event { background: #dbeafe; color: #2563eb; }
        .general { background: #f3f4f6; color: #374151; }
        .fee_reminder { background: #fef3c7; color: #d97706; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $announcement->title }}</h1>
    </div>
    
    <div class="content">
        <div class="badge {{ $announcement->type }}">
            {{ ucfirst(str_replace('_', ' ', $announcement->type)) }}
        </div>
        
        <div style="margin-bottom: 20px;">
            {!! nl2br(e($announcement->content)) !!}
        </div>
        
        <p style="font-size: 14px; color: #6b7280;">
            Published on {{ $announcement->published_at->format('F d, Y') }} by {{ $announcement->creator->name }}
        </p>
    </div>
    
    <div class="footer">
        <p>This is an automated message from Yuvans Club Management System.</p>
    </div>
</body>
</html>