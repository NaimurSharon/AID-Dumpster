<!DOCTYPE html>
<html>
<head>
    <title>Membership Application Status</title>
    <style type="text/css">
        /* Same styling as your existing template */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .email-header {
            background-color: #F44336;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        .email-content {
            padding: 30px;
        }
        .action-button {
            display: inline-block;
            background-color: #F44336;
            color: white !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 4px;
            font-weight: 500;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Membership Application Status</h1>
        </div>
        
        <div class="email-content">
            <p>Dear {{ $member->full_name }},</p>
            
            <p>Thank you for your interest in joining our organization.</p>
            
            <p>After careful review, we regret to inform you that your membership application has not been approved at this time.</p>
            
            <p>We appreciate the time you took to complete the application process and encourage you to consider applying again in the future.</p>
            
            <p>If you have any questions about this decision, please feel free to contact us.</p>
            
            <a href="{{ url('/contact') }}" class="action-button">Contact Us</a>
            
            <p>Best regards,<br>The Membership Team</p>
        </div>
    </div>
</body>
</html>