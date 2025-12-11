<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Invitation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #28a745;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 30px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background-color: #28a745;
            color: #ffffff;
            padding: 12px 24px;
            margin-top: 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .footer {
            padding: 15px;
            font-size: 12px;
            color: #6c757d;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>You're Invited as an Admin!</h2>
        </div>
        <div class="content">
            <p>Hello <?= htmlspecialchars($first_name . ' ' . $last_name) ?>,</p>
            <p>You have been invited to join the <strong>UCC Alumni Portal</strong> as an administrator.</p>
            <p>Click the button below to set up your admin account and access the portal:</p>
            <a href="<?= $activation_link ?>" class="btn">Activate Account</a>
            <p>If the button doesn’t work, copy and paste this URL into your browser:</p>
            <p><a href="<?= $activation_link ?>"><?= $activation_link ?></a></p>
            <p>Welcome aboard!</p>
            <p>— UCC Alumni Portal Team</p>
        </div>
        <div class="footer">
            &copy; <?= date('Y') ?> UCC Alumni Portal. All rights reserved.
        </div>
    </div>
</body>
</html>
