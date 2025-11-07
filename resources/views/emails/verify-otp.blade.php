<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email Verification</title>
</head>
<body>
    <h2 style="color:#333;">Verify Your Email Address</h2>
    <p>Hello 👋</p>
    <p>Your One-Time Password (OTP) is:</p>

    <h1 style="color:#4CAF50; font-size:32px; letter-spacing:3px;">{{ $otp }}</h1>

    <p>This code will expire in 10 minutes.</p>

    <br>
    <p>Thanks,<br><strong>{{ config('app.name') }}</strong></p>
</body>
</html>
