<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verification Code</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2 style="color: #1f2937; text-align: center;">Official Voting System</h2>
        <p style="color: #4b5563; font-size: 16px;">Hello,</p>
        <p style="color: #4b5563; font-size: 16px;">You requested a One-Time Password (OTP) to securely access your voting ballot. Please use the verification code below:</p>
        
        <div style="background: #eef2ff; border: 2px dashed #6366f1; padding: 15px; text-align: center; font-size: 32px; font-weight: bold; color: #4f46e5; letter-spacing: 5px; margin: 20px 0; border-radius: 6px;">
            {{ $otp }}
        </div>

        <p style="color: #6b7280; font-size: 14px; text-align: center;">This code will expire in 10 minutes. If you did not request this, please ignore this email.</p>
    </div>
</body>
</html>