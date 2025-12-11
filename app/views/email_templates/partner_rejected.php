<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partnership Application Update</title>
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
            border-left: 4px solid #6c757d;
            padding: 15px;
            margin: 20px 0;
        }
        .reason-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .reason-box strong {
            color: #856404;
        }
        .alternative-box {
            background-color: #e7f3ff;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .alternative-box h3 {
            color: #0066cc;
            margin-top: 0;
            font-size: 18px;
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
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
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
            <h1>Partnership Application Update</h1>
        </div>
        
        <div class="email-body">
            <h2>Dear <?php echo htmlspecialchars($contact_person); ?>,</h2>
            
            <p>Thank you for your interest in partnering with the University Alumni Portal. We have carefully reviewed your application for <strong><?php echo htmlspecialchars($company_name); ?></strong>.</p>
            
            <div class="info-box">
                <p>After thorough consideration, we regret to inform you that we are unable to approve your partnership application at this time.</p>
            </div>
            
            <?php if (!empty($rejection_reason)): ?>
            <div class="reason-box">
                <strong>Reason:</strong><br>
                <?php echo nl2br(htmlspecialchars($rejection_reason)); ?>
            </div>
            <?php endif; ?>
            
            <p>This decision was made based on our current partnership criteria and program capacity. Please note that this does not reflect negatively on your organization.</p>
            
            <div class="alternative-box">
                <h3>Alternative Options:</h3>
                <ul>
                    <li><strong>Reapply Later:</strong> You may reapply after 6 months if your circumstances change or if you can address the concerns mentioned above.</li>
                    <li><strong>Job Board Access:</strong> Consider posting individual job opportunities through our standard job board (if available).</li>
                    <li><strong>Alumni Events:</strong> Participate in our alumni networking events and career fairs.</li>
                    <li><strong>Sponsorship:</strong> Explore sponsorship opportunities for alumni events and programs.</li>
                </ul>
            </div>
            
            <div class="divider"></div>
            
            <div class="alternative-box">
                <h3>📞 Have Questions?</h3>
                <p>If you would like more information about this decision or wish to discuss alternative ways to engage with our alumni community, please contact us:</p>
                <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($admin_email ?? 'admin@alumni.edu'); ?>" style="color: #0066cc; text-decoration: none;"><?php echo htmlspecialchars($admin_email ?? 'admin@alumni.edu'); ?></a></p>
                <?php if (!empty($admin_phone)): ?>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($admin_phone); ?></p>
                <?php endif; ?>
                <p>Our team is available to answer any questions you may have about this decision or discuss other opportunities to connect with our alumni network.</p>
            </div>
            
            <p>We appreciate your interest in our alumni network and wish you success in your recruitment efforts.</p>
            
            <p>Best regards,<br>
            <strong>University Alumni Portal Team</strong></p>
        </div>
        
        <div class="email-footer">
            <p>For inquiries, please contact us at the email address provided above.</p>
            <p>&copy; <?php echo date('Y'); ?> University Alumni Portal. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
