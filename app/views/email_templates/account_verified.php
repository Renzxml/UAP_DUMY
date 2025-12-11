<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify Your Account</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            padding: 32px 24px;
        }
        h1 {
            color: #0073e6;
            font-size: 1.6em;
            margin-bottom: 16px;
        }
        p {
            color: #333;
            line-height: 1.6;
            margin: 12px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 28px;
            background-color: #0073e6;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin: 18px 0;
            transition: background 0.2s;
        }
        .btn:hover {
            background-color: #005bb5;
        }
        .footer {
            margin-top: 28px;
            color: #888;
            font-size: 0.95em;
            text-align: center;
        }
        .url {
            word-break: break-all;
            color: #0073e6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to UCC Alumni!</h1>
        <p>Hello <?= htmlspecialchars($first_name . ' ' . $last_name) ?>,</p>
        <p>You have been invited to join the <strong>UCC Alumni</strong>.</p>
        <p>Click the button below to verify your account and access the portal:</p>
        <a href="<?= $activation_link ?>" class="btn">Verify Account</a>
        <p>If the button doesn’t work, copy and paste this URL into your browser:</p>
        <p class="url"><a href="<?= $activation_link ?>"><?= $activation_link ?></a></p>
        <div class="footer">
            <p>Welcome aboard!</p>
            <p>— UCC Alumni Portal Team</p>
        </div>
    </div>
</body>
</html>
