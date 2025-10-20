<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Your Appointment</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #667eea; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 30px; }
        .appointment-details { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #667eea; }
        .confirm-button { 
            display: inline-block; 
            background: #28a745; 
            color: white; 
            padding: 15px 30px; 
            text-decoration: none; 
            border-radius: 5px; 
            margin: 20px 0;
            font-weight: bold;
        }
        .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Confirm Your Appointment</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $appointment->client_name ?? 'there' }}!</h2>
            
            <p>Thank you for booking an appointment with us. Please confirm your booking by clicking the button below:</p>
            
            <div class="appointment-details">
                <h3>Appointment Details:</h3>
                <p><strong>Service:</strong> {{ $appointment->service->name }}</p>
                <p><strong>Date:</strong> {{ $appointment->date->format('l, F j, Y') }}</p>
                <p><strong>Time:</strong> {{ $appointment->time->format('g:i A') }}</p>
                <p><strong>Duration:</strong> {{ $appointment->service->duration_minutes }} minutes</p>
                <p><strong>Price:</strong> ${{ number_format($appointment->service->price, 2) }}</p>
                @if($appointment->notes)
                    <p><strong>Notes:</strong> {{ $appointment->notes }}</p>
                @endif
            </div>
            
            <div style="text-align: center;">
                <a href="{{ $confirmationUrl }}" class="confirm-button">
                    ✅ Confirm Appointment
                </a>
            </div>
            
            <div class="warning">
                <strong>⚠️ Important:</strong> This confirmation link will expire in 15 minutes (at {{ $expiresAt->format('g:i A') }}). 
                If you don't confirm your appointment by then, it will be automatically cancelled.
            </div>
            
            <p>If you're having trouble with the button above, copy and paste this link into your browser:</p>
            <p style="word-break: break-all; background: #f1f1f1; padding: 10px; border-radius: 3px;">
                {{ $confirmationUrl }}
            </p>
        </div>
        
        <div class="footer">
            <p>If you didn't request this appointment, please ignore this email.</p>
            <p>© {{ date('Y') }} Your Business Name. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
