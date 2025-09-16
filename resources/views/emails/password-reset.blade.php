<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset - J4win Massage</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #1f7aec;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1f7aec;
            margin-bottom: 10px;
        }
        .content {
            margin-bottom: 30px;
        }
        .reset-button {
            display: inline-block;
            background: linear-gradient(135deg, #1f7aec, #4a90e2);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
            transition: all 0.3s ease;
        }
        .reset-button:hover {
            background: linear-gradient(135deg, #1a6bd1, #3d7bc6);
            transform: translateY(-2px);
        }
        .security-note {
            background: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #1f7aec;
            margin: 20px 0;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .expiry-notice {
            color: #e74c3c;
            font-weight: bold;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">J4win Massage</div>
            <p>Password Reset Request</p>
        </div>

        <div class="content">
            <h2>Hello!</h2>
            
            <p>You are receiving this email because we received a password reset request for your account.</p>
            
            <div style="text-align: center;">
                <a href="{{ $url }}" class="reset-button">Reset Password</a>
            </div>
            
            <div class="expiry-notice">
                This password reset link will expire in 60 minutes.
            </div>
            
            <div class="security-note">
                <strong>Security Notice:</strong>
                <ul>
                    <li>If you did not request a password reset, no further action is required.</li>
                    <li>Never share this link with anyone.</li>
                    <li>This link can only be used once.</li>
                    <li>For your security, we recommend using a strong, unique password.</li>
                </ul>
            </div>
            
            <p>If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:</p>
            <p style="word-break: break-all; color: #1f7aec; font-size: 14px;">{{ $url }}</p>
        </div>

        <div class="footer">
            <p>Thank you for choosing J4win Massage!</p>
            <p>If you have any questions, please contact our support team.</p>
            <p>&copy; {{ date('Y') }} J4win Massage. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
