<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .email-header {
            background: #0052cc;
            color: #fff;
            padding: 32px 32px 24px 32px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .email-body {
            padding: 32px;
            color: #333;
            font-size: 16px;
            line-height: 1.7;
        }
        .email-footer {
            background: #f4f6f8;
            color: #888;
            text-align: center;
            padding: 20px 32px;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 32px;
            background: #0052cc;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Registration Successful</h1>
        </div>
        <div class="email-body">
            <p>Hi <?= htmlspecialchars($firstName) ?>,</p>
            <p>Thank you for registering with the Alumni Portal.</p>
            <p>Your registration is being processed. Please wait for a follow-up email confirming that your account has been verified.</p>
            <p>If you did not perform this registration, please ignore this email or contact our support immediately. Someone may be trying to access your account.</p>
            <a href="mailto:support@alumni-portal.com" class="button">Contact Support</a>
            <p style="margin-top:32px;">Regards,<br><strong>Alumni Portal Team</strong></p>
        </div>
        <div class="email-footer">
            &copy; <?= date('Y') ?> Alumni Portal. All rights reserved.
        </div>
    </div>
</body>
</html>
