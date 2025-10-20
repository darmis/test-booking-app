<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appointment Confirmed</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 30px; }
        .appointment-details { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #28a745; }
        .next-steps { background: #e7f3ff; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .footer { text-align: center; color: #666; font-size: 12px; margin-top: 30px; }
        .success-icon { font-size: 48px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">🎉</div>
            <h1>Your Appointment is Confirmed!</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $appointment->client_name ?? 'there' }}!</h2>
            
            <p>Great news! Your appointment has been successfully confirmed. We're looking forward to seeing you!</p>
            
            <div class="appointment-details">
                <h3>✅ Confirmed Appointment Details:</h3>
                <p><strong>Service:</strong> {{ $appointment->service->name }}</p>
                <p><strong>Date:</strong> {{ $appointment->date->format('l, F j, Y') }}</p>
                <p><strong>Time:</strong> {{ $appointment->time->format('g:i A') }}</p>
                <p><strong>Duration:</strong> {{ $appointment->service->duration_minutes }} minutes</p>
                <p><strong>Price:</strong> ${{ number_format($appointment->service->price, 2) }}</p>
                <p><strong>Confirmed at:</strong> {{ $appointment->confirmed_at->format('g:i A') }} on {{ $appointment->confirmed_at->format('F j, Y') }}</p>
                @if($appointment->notes)
                    <p><strong>Notes:</strong> {{ $appointment->notes }}</p>
                @endif
            </div>
            
            <div class="next-steps">
                <h3>📋 What's Next?</h3>
                <ul>
                    <li>📅 <strong>Add to Calendar:</strong> Save this appointment to your calendar</li>
                    <li>📍 <strong>Our Location:</strong> [Your Business Address]</li>
                    <li>📞 <strong>Contact Us:</strong> [Your Phone Number] if you need to reschedule</li>
                    <li>⏰ <strong>Arrival Time:</strong> Please arrive 5 minutes early</li>
                    <li>🚗 <strong>Parking:</strong> [Parking instructions if applicable]</li>
                </ul>
            </div>
            
            <div style="background: #fff3cd; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <h4>📝 Important Reminders:</h4>
                <ul>
                    <li>Please bring a valid ID</li>
                    <li>Arrive 5 minutes before your appointment time</li>
                    <li>Contact us at least 24 hours in advance if you need to reschedule</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p>We're excited to see you soon!</p>
            <p>© {{ date('Y') }} Your Business Name. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
