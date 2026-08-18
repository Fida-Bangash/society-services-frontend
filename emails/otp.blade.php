<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif;">
    <h2>Hello {{ $userName }},</h2>
    <p>Thank you for registering. Your OTP verification code is:</p>
    <h1 style="letter-spacing: 5px;">{{ $otp }}</h1>
    <p>This code will expire in 10 minutes.</p>
    <p>If you did not request this, please ignore this email.</p>
</body>
</html>