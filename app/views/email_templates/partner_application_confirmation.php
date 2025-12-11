<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Application Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .email-body {
            padding: 30px;
        }
        .email-body h2 {
            color: #667eea;
            font-size: 20px;
            margin-top: 0;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
        }
        .info-box strong {
            color: #667eea;
        }
        .next-steps {
            background-color: #e7f3ff;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .next-steps h3 {
            color: #0066cc;
            margin-top: 0;
            font-size: 18px;
        }
        .next-steps ol {
            margin: 10px 0;
            padding-left: 20px;
        }
        .next-steps li {
            margin: 8px 0;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #667eea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
            font-weight: 600;
        }
        .divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 25px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🎉 Application Received!</h1>
        </div>
        
        <div class="email-body">
            <h2>Dear <?php echo htmlspecialchars($contact_person); ?>,</h2>
            
            <p>Thank you for your interest in becoming a partner with the University Alumni Portal! We have successfully received your partnership application.</p>
            
            <div class="info-box">
                <strong>Application Details:</strong><br>
                Company Name: <?php echo htmlspecialchars($company_name); ?><br>
                Email: <?php echo htmlspecialchars($email); ?><br>
                Submitted: <?php echo htmlspecialchars($date); ?>
            </div>
            
            <div class="next-steps">
                <h3>What Happens Next?</h3>
                <ol>
                    <li><strong>Review Process:</strong> Our team will carefully review your application within 3-5 business days.</li>
                    <li><strong>Verification:</strong> We may contact you for additional information or clarification.</li>
                    <li><strong>Decision:</strong> You will receive an email notification with our decision.</li>
                    <li><strong>Onboarding:</strong> If approved, you'll receive login credentials and access to the partner portal.</li>
                </ol>
            </div>
            
            <p>As a partner, you will be able to:</p>
            <ul>
                <li>Post up to 3 job opportunities per month</li>
                <li>Access our talented alumni network</li>
                <li>Manage your job postings through a dedicated portal</li>
                <li>Track application views and engagement</li>
            </ul>
            
            <div class="divider"></div>
            
            <p><strong>Questions?</strong> If you have any questions about your application or the partnership program, please don't hesitate to contact us.</p>
            
            <p>We appreciate your interest in connecting with our alumni community!</p>
            
            <p>Best regards,<br>
            <strong>University Alumni Portal Team</strong></p>
        </div>
        
        <div class="email-footer">
            <p>This is an automated message. Please do not reply directly to this email.</p>
            <p>&copy; <?php echo date('Y'); ?> University Alumni Portal. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
