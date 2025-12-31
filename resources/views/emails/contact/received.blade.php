<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Baru - KickZone Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a73e8, #34a853); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
        .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 10px 10px; border: 1px solid #e9ecef; }
        .info-item { margin-bottom: 15px; }
        .label { font-weight: bold; color: #1a73e8; }
        .message-box { background: white; padding: 15px; border-radius: 8px; border-left: 4px solid #34a853; margin-top: 15px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #dee2e6; color: #6c757d; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📨 Pesan Baru dari Kontak KickZone</h1>
        </div>
        
        <div class="content">
            <div class="info-item">
                <span class="label">Nama:</span> {{ $message->full_name }}
            </div>
            
            <div class="info-item">
                <span class="label">Email:</span> {{ $message->email }}
            </div>
            
            <div class="info-item">
                <span class="label">Telepon:</span> {{ $message->telephone }}
            </div>
            
            <div class="info-item">
                <span class="label">Subjek:</span> {{ $message->subject_text }}
            </div>
            
            <div class="info-item">
                <span class="label">Tanggal:</span> {{ $message->created_at->translatedFormat('d F Y H:i') }}
            </div>
            
            <div class="message-box">
                <p><strong>Pesan:</strong></p>
                <p>{{ $message->message }}</p>
            </div>
            
            <div class="info-item">
                <span class="label">IP Address:</span> {{ $message->ip_address }}
            </div>
            
            <div class="info-item">
                <span class="label">User Agent:</span> {{ Str::limit($message->user_agent, 100) }}
            </div>
            
            <div class="footer">
                <p>Pesan ini dikirim melalui formulir kontak di website KickZone.</p>
                <p>&copy; {{ date('Y') }} KickZone. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>