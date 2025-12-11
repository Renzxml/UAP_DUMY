<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partnership Approved</title>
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
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .email-header .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .email-body {
            padding: 30px;
        }
        .email-body h2 {
            color: #11998e;
            font-size: 20px;
            margin-top: 0;
        }
        .credentials-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }
        .credentials-box h3 {
            margin: 0 0 15px 0;
            font-size: 18px;
        }
        .credential-item {
            background-color: rgba(255,255,255,0.2);
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            word-break: break-all;
        }
        .credential-label {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        .button {
            display: inline-block;
            padding: 14px 35px;
            background-color: #11998e;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: 600;
            font-size: 16px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 25px 0;
        }
        .feature-item {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }
        .feature-item .icon {
            font-size: 24px;
            margin-bottom: 8px;
        }
        .feature-item .title {
            font-weight: 600;
            color: #11998e;
            margin-bottom: 5px;
        }
        .feature-item .desc {
            font-size: 13px;
            color: #666;
        }
        .warning-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .warning-box strong {
            color: #856404;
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
            <div class="icon">✅</div>
            <h1>Welcome to Our Partner Network!</h1>
        </div>
        
        <div class="email-body">
            <h2>Congratulations, <?php echo htmlspecialchars($contact_person); ?>!</h2>
            
            <p>We are thrilled to inform you that <strong><?php echo htmlspecialchars($company_name); ?></strong> has been approved as an official partner of the University Alumni Portal!</p>
            
            <p>You now have access to our talented alumni network and can start posting job opportunities immediately.</p>
            
            <div class="credentials-box">
                <h3>🔐 Your Login Credentials</h3>
                <div class="credential-item">
                    <div class="credential-label">Email / Username</div>
                    <strong><?php echo htmlspecialchars($email); ?></strong>
                </div>
                <div class="credential-item">
                    <div class="credential-label">Temporary Password</div>
                    <strong><?php echo htmlspecialchars($password); ?></strong>
                </div>
            </div>
            
            <div class="warning-box">
                <strong>⚠️ Important Security Notice:</strong><br>
                Please change your password immediately after your first login. This temporary password will expire in 7 days.
            </div>
            
            <div style="text-align: center;">
                <a href="<?php echo htmlspecialchars($portal_url); ?>" class="button">Access Partner Portal →</a>
            </div>
            
            <div class="divider"></div>
            
            <h3 style="color: #11998e;">Your Partner Benefits:</h3>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="icon">📝</div>
                    <div class="title">Job Postings</div>
                    <div class="desc">3 jobs per month</div>
                </div>
                <div class="feature-item">
                    <div class="icon">👥</div>
                    <div class="title">Alumni Network</div>
                    <div class="desc">Access talented graduates</div>
                </div>
                <div class="feature-item">
                    <div class="icon">📊</div>
                    <div class="title">Analytics</div>
                    <div class="desc">Track job views & engagement</div>
                </div>
                <div class="feature-item">
                    <div class="icon">⚡</div>
                    <div class="title">Easy Management</div>
                    <div class="desc">Intuitive portal interface</div>
                </div>
            </div>
            
            <div class="divider"></div>
            
            <h3 style="color: #11998e;">Getting Started:</h3>
            <ol>
                <li><strong>Login:</strong> Use the credentials above to access your partner portal</li>
                <li><strong>Update Profile:</strong> Complete your company profile and change your password</li>
                <li><strong>Post Jobs:</strong> Create your first job posting to reach our alumni</li>
                <li><strong>Manage:</strong> Track applications and manage your postings from the dashboard</li>
            </ol>
            
            <p><strong>Need Help?</strong> Our support team is here to assist you. Check out the partner guide in your portal or contact us directly.</p>
            
            <p>We're excited to have you as a partner and look forward to a successful collaboration!</p>
            
            <p>Best regards,<br>
            <strong>University Alumni Portal Team</strong></p>
        </div>
        
        <div class="email-footer">
            <p>Keep this email secure as it contains your login credentials.</p>
            <p>&copy; <?php echo date('Y'); ?> University Alumni Portal. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
