<?php
/**
 * Partner Quota Reset Cron Job
 * 
 * This script resets the monthly job posting quota for all approved partners.
 * Should be run on the 1st day of each month via cron job.
 * 
 * Usage: php app/cron/reset_partner_quota.php
 * Cron: 0 0 1 * * php /path/to/app/cron/reset_partner_quota.php
 */

// Prevent direct browser access
if (php_sapi_name() !== 'cli') {
    die("This script can only be run from command line.\n");
}

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(dirname(__DIR__)));

// Load database configuration
require_once BASE_PATH . '/config/db.php';

// Load PartnerModel
require_once BASE_PATH . '/app/models/PartnerModel.php';

// Initialize log file
$logFile = BASE_PATH . '/app/cron/logs/quota_reset_' . date('Y-m') . '.log';
$logDir = dirname($logFile);

// Create log directory if it doesn't exist
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

/**
 * Log message to file and console
 */
function logMessage($message, $level = 'INFO') {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] [{$level}] {$message}\n";
    
    // Write to log file
    file_put_contents($logFile, $logEntry, FILE_APPEND);
    
    // Output to console
    echo $logEntry;
}

/**
 * Send quota reset notification email to partner
 */
function sendQuotaResetEmail($partner, $pdo) {
    try {
        // Load email configuration
        $emailConfig = include BASE_PATH . '/config/email.php';
        
        // Prepare email data
        $emailData = [
            'contact_person' => $partner['contact_person'],
            'company_name' => $partner['company_name'],
            'month_name' => date('F Y'),
            'portal_url' => defined('BASE_URL') ? BASE_URL . '/partner/dashboard' : 'https://alumniportal.ucc.bsit4c.com/partner/dashboard'
        ];
        
        // Load email template
        $templatePath = BASE_PATH . '/app/views/email_templates/partner_quota_reset.php';
        
        if (file_exists($templatePath)) {
            extract($emailData);
            ob_start();
            include $templatePath;
            $emailBody = ob_get_clean();
        } else {
            // Fallback email body
            $emailBody = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #28a745; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background: #f9f9f9; }
                    .button { display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                    .footer { padding: 20px; text-align: center; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>📊 Monthly Quota Reset</h1>
                    </div>
                    <div class='content'>
                        <h2>Hello {$emailData['contact_person']},</h2>
                        <p>Great news! Your monthly job posting quota has been reset for <strong>{$emailData['month_name']}</strong>.</p>
                        <p>You can now post up to <strong>3 new job opportunities</strong> this month.</p>
                        <p style='text-align: center;'>
                            <a href='{$emailData['portal_url']}' class='button'>Post a Job Now</a>
                        </p>
                        <p>Thank you for being a valued partner of UCC Alumni Portal!</p>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " UCC Alumni Portal. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
        }
        
        // Send email using PHPMailer if available
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            $mail->isSMTP();
            $mail->Host = $emailConfig['host'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $emailConfig['username'] ?? '';
            $mail->Password = $emailConfig['password'] ?? '';
            $mail->SMTPSecure = $emailConfig['encryption'] ?? 'tls';
            $mail->Port = $emailConfig['port'] ?? 587;
            
            $mail->setFrom(
                $emailConfig['from_email'] ?? 'noreply@ucc-alumni.edu.ph',
                $emailConfig['from_name'] ?? 'UCC Alumni Portal'
            );
            $mail->addAddress($partner['email']);
            
            $mail->isHTML(true);
            $mail->Subject = 'Monthly Job Posting Quota Reset - UCC Alumni Portal';
            $mail->Body = $emailBody;
            
            $mail->send();
            return true;
        } else {
            // Fallback to PHP mail()
            $from = $emailConfig['from_email'] ?? 'noreply@ucc-alumni.edu.ph';
            $fromName = $emailConfig['from_name'] ?? 'UCC Alumni Portal';
            
            $headers = "From: {$fromName} <{$from}>\r\n";
            $headers .= "Reply-To: {$from}\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            return mail(
                $partner['email'],
                'Monthly Job Posting Quota Reset - UCC Alumni Portal',
                $emailBody,
                $headers
            );
        }
    } catch (Exception $e) {
        logMessage("Failed to send email to {$partner['email']}: " . $e->getMessage(), 'ERROR');
        return false;
    }
}

// Start execution
logMessage("========================================");
logMessage("Starting Partner Quota Reset Process");
logMessage("========================================");

try {
    // Initialize PartnerModel
    $partnerModel = new PartnerModel($pdo);
    
    // Get current month
    $currentMonth = date('Y-m');
    logMessage("Current month: {$currentMonth}");
    
    // Get all approved partners
    logMessage("Fetching approved partners...");
    $partners = $partnerModel->getAllPartners('approved');
    $totalPartners = count($partners);
    
    logMessage("Found {$totalPartners} approved partners");
    
    if ($totalPartners === 0) {
        logMessage("No approved partners found. Exiting.", 'WARNING');
        exit(0);
    }
    
    // Reset quota for each partner
    $successCount = 0;
    $failCount = 0;
    $emailSuccessCount = 0;
    $emailFailCount = 0;
    
    logMessage("Starting quota reset for all partners...");
    
    foreach ($partners as $partner) {
        $partnerId = $partner['id'];
        $companyName = $partner['company_name'];
        $email = $partner['email'];
        
        logMessage("Processing partner #{$partnerId}: {$companyName}");
        
        try {
            // Reset quota in database
            $sql = "INSERT INTO uap_partner_quota (partner_id, month_year, jobs_posted, quota_limit, created_at, updated_at)
                    VALUES (?, ?, 0, 3, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE 
                        jobs_posted = 0,
                        updated_at = NOW()";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$partnerId, $currentMonth]);
            
            if ($result) {
                $successCount++;
                logMessage("  ✓ Quota reset successful for {$companyName}");
                
                // Send notification email
                logMessage("  → Sending notification email to {$email}");
                if (sendQuotaResetEmail($partner, $pdo)) {
                    $emailSuccessCount++;
                    logMessage("  ✓ Email sent successfully");
                } else {
                    $emailFailCount++;
                    logMessage("  ✗ Failed to send email", 'WARNING');
                }
            } else {
                $failCount++;
                logMessage("  ✗ Failed to reset quota for {$companyName}", 'ERROR');
            }
            
        } catch (PDOException $e) {
            $failCount++;
            logMessage("  ✗ Database error for {$companyName}: " . $e->getMessage(), 'ERROR');
        }
        
        // Small delay to avoid overwhelming email server
        usleep(100000); // 0.1 second delay
    }
    
    // Summary
    logMessage("========================================");
    logMessage("Quota Reset Summary");
    logMessage("========================================");
    logMessage("Total partners processed: {$totalPartners}");
    logMessage("Successful quota resets: {$successCount}");
    logMessage("Failed quota resets: {$failCount}");
    logMessage("Emails sent successfully: {$emailSuccessCount}");
    logMessage("Emails failed: {$emailFailCount}");
    logMessage("========================================");
    
    if ($failCount > 0) {
        logMessage("Process completed with errors", 'WARNING');
        exit(1);
    } else {
        logMessage("Process completed successfully", 'SUCCESS');
        exit(0);
    }
    
} catch (Exception $e) {
    logMessage("Fatal error: " . $e->getMessage(), 'ERROR');
    logMessage("Stack trace: " . $e->getTraceAsString(), 'ERROR');
    exit(1);
}
