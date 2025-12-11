<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Quota Reset</title>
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
            color: #667eea;
            font-size: 20px;
            margin-top: 0;
        }
        .quota-box {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #ffffff;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
        }
        .quota-box h3 {
            margin: 0 0 15px 0;
            font-size: 22px;
        }
        .quota-number {
            font-size: 48px;
            font-weight: bold;
            margin: 15px 0;
        }
        .quota-label {
            font-size: 16px;
            opacity: 0.95;
        }
        .button {
            display: inline-block;
            padding: 14px 35px;
            background-color: #667eea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: 600;
            font-size: 16px;
        }
        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #0066cc;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box strong {
            color: #0066cc;
        }
        .tips-box {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .tips-box h3 {
            color: #667eea;
            margin-top: 0;
            font-size: 18px;
        }
        .tips-box ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .tips-box li {
            margin: 8px 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 25px 0;
        }
        .stat-item {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }
        .stat-item .icon {
            font-size: 24px;
            margin-bottom: 8px;
        }
        .stat-item .value {
            font-size: 24px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 5px;
        }
        .stat-item .label {
            font-size: 13px;
            color: #666;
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
            <div class="icon">🔄</div>
            <h1>Your Monthly Quota Has Been Reset!</h1>
        </div>
        
        <div class="email-body">
            <h2>Hello, <?php echo htmlspecialchars($contact_person); ?>!</h2>
            
            <p>Great news! Your monthly job posting quota for <strong><?php echo htmlspecialchars($company_name); ?></strong> has been refreshed and is ready to use.</p>
            
            <div class="quota-box">
                <h3>📊 Your New Quota</h3>
                <div class="quota-number">3</div>
                <div class="quota-label">Job Postings Available for <?php echo htmlspecialchars($month_name); ?></div>
            </div>
            
            <div class="info-box">
                <strong>💡 Quick Reminder:</strong><br>
                You can now post up to 3 new job opportunities this month. Your quota resets automatically on the 1st of each month.
            </div>
            
            <div style="text-align: center;">
                <a href="<?php echo htmlspecialchars($portal_url); ?>" class="button">Post a Job Now →</a>
            </div>
            
            <?php if (isset($last_month_stats) && $last_month_stats): ?>
            <div class="divider"></div>
            
            <h3 style="color: #667eea;">📈 Last Month's Performance:</h3>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="icon">📝</div>
                    <div class="value"><?php echo htmlspecialchars($last_month_stats['jobs_posted'] ?? 0); ?></div>
                    <div class="label">Jobs Posted</div>
                </div>
                <div class="stat-item">
                    <div class="icon">👁️</div>
                    <div class="value"><?php echo htmlspecialchars($last_month_stats['total_views'] ?? 0); ?></div>
                    <div class="label">Total Views</div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="divider"></div>
            
            <div class="tips-box">
                <h3>💼 Tips for Effective Job Postings:</h3>
                <ul>
                    <li><strong>Be Specific:</strong> Include clear job titles and detailed descriptions</li>
                    <li><strong>Highlight Benefits:</strong> Mention salary range, benefits, and growth opportunities</li>
                    <li><strong>Set Realistic Requirements:</strong> Focus on essential qualifications</li>
                    <li><strong>Update Regularly:</strong> Keep your postings current and remove filled positions</li>
                    <li><strong>Respond Promptly:</strong> Engage with interested candidates quickly</li>
                </ul>
            </div>
            
            <p><strong>Need Help?</strong> Visit your partner dashboard for guides, analytics, and support resources.</p>
            
            <p>We look forward to seeing your new job postings and helping you connect with talented alumni!</p>
            
            <p>Best regards,<br>
            <strong>University Alumni Portal Team</strong></p>
        </div>
        
        <div class="email-footer">
            <p>This is an automated monthly notification.</p>
            <p>&copy; <?php echo date('Y'); ?> University Alumni Portal. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
