<!DOCTYPE html>
<html>
<head>
    <title>Provider Account Approved</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style type="text/css">
        /* Base Styles */
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Email Container */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }
        
        /* Header Section */
        .email-header {
            background: linear-gradient(135deg, #2196F3 0%, #0D47A1 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-bottom: 4px solid #1976D2;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        /* Content Section */
        .email-content {
            padding: 35px 40px;
        }
        
        .email-content p {
            margin-bottom: 20px;
            font-size: 16px;
            color: #444;
        }
        
        /* Credentials Box */
        .credentials {
            background-color: #f5f9ff;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            border-left: 4px solid #2196F3;
        }
        
        .credentials p {
            margin: 10px 0;
            font-size: 15px;
        }
        
        .credentials strong {
            color: #0D47A1;
            font-weight: 600;
            display: inline-block;
            width: 80px;
        }
        
        /* Action Button */
        .action-button {
            display: inline-block;
            background: linear-gradient(to right, #2196F3, #0D47A1);
            color: white !important;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(33, 150, 243, 0.3);
        }
        
        .action-button:hover {
            background: linear-gradient(to right, #1E88E5, #1565C0);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4);
        }
        
        /* Footer */
        .email-footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 14px;
            border-top: 1px solid #eee;
            background-color: #f9f9f9;
        }
        
        /* Responsive Adjustments */
        @media only screen and (max-width: 600px) {
            .email-content {
                padding: 25px;
            }
            
            .email-header {
                padding: 25px;
            }
            
            .email-header h1 {
                font-size: 24px;
            }
            
            .credentials {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🚀 Provider Account Approved!</h1>
        </div>
        
        <div class="email-content">
            <p>Dear <strong>{{ $provider->contact_person }}</strong>,</p>
            
            <p>We're pleased to inform you that your provider application has been approved! You can now start offering your services through our platform.</p>
            
            <p>Your provider account has been successfully created with the following credentials:</p>
            
            <div class="credentials">
                <p><strong>Email:</strong> {{ $provider->email }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
            </div>
            
            <p style="color: #d32f2f; font-weight: 500;">For security reasons, please change your password immediately after your first login.</p>
            
            <div style="text-align: center;">
                <a href="{{ url('/login') }}" class="action-button">Access Your Provider Dashboard</a>
            </div>
            
            <p>As an approved provider, you now have access to:</p>
            <ul style="margin-left: 20px; color: #444;">
                <li>Provider dashboard to manage your services</li>
                <li>Client management tools</li>
                <li>Service scheduling system</li>
                <li>Payment processing</li>
                <li>Performance analytics</li>
            </ul>
            
            <p>If you have any questions or need assistance setting up your provider profile, our support team is ready to help at <a href="mailto:support@example.com" style="color: #2196F3; text-decoration: none;">providers@example.com</a>.</p>
            
            <p>We look forward to working with you!</p>
            
            <p>Best regards,<br>
            <strong>The Provider Team</strong><br>
            <span style="color: #2196F3;">Your Organization Name</span></p>
        </div>
        
        <div class="email-footer">
            <p>© {{ date('Y') }} Your Organization. All rights reserved.</p>
            <p>
                <a href="#" style="color: #2196F3; text-decoration: none; margin: 0 10px;">Privacy Policy</a> | 
                <a href="#" style="color: #2196F3; text-decoration: none; margin: 0 10px;">Terms of Service</a>
            </p>
        </div>
    </div>
</body>
</html>