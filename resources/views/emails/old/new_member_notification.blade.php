<!DOCTYPE html>
<html>
<head>
    <title>New Member Registration</title>
    <style type="text/css">
        /* Base Styles */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        
        /* Email Container */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        /* Header */
        .email-header {
            background-color: #4a6ee0;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        /* Content */
        .email-content {
            padding: 30px;
        }
        
        .intro-text {
            font-size: 16px;
            margin-bottom: 25px;
            color: #555555;
        }
        
        /* Details Table */
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        
        .details-table tr:not(:last-child) {
            border-bottom: 1px solid #eeeeee;
        }
        
        .details-table td {
            padding: 12px 0;
            vertical-align: top;
        }
        
        .detail-label {
            font-weight: 600;
            color: #555555;
            width: 35%;
            padding-right: 15px;
        }
        
        .detail-value {
            color: #222222;
        }
        
        /* Footer */
        .email-footer {
            background-color: #f9f9f9;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #888888;
        }
        
        .action-button {
            display: inline-block;
            background-color: #4a6ee0;
            color: white !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 4px;
            font-weight: 500;
            margin: 20px 0;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100%;
                border-radius: 0;
            }
            
            .detail-label {
                width: 40%;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>New Member Registration</h1>
        </div>
        
        <div class="email-content">
            
            <div style="text-align: center; margin-bottom: 25px;">
                <img src="https://www.gravatar.com/avatar/{{ md5(strtolower(trim($member->email))) }}?s=200&d=mp" 
                     style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #4a6ee0;">
            </div>
            <p class="intro-text">A new member has joined your organization. Here are the details:</p>
            
            <table class="details-table">
                <tr>
                    <td class="detail-label">Full Name:</td>
                    <td class="detail-value">{{ $member->full_name }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Email:</td>
                    <td class="detail-value">{{ $member->email }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Phone:</td>
                    <td class="detail-value">{{ $member->phone }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Address:</td>
                    <td class="detail-value">{{ $member->address }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Occupation:</td>
                    <td class="detail-value">{{ $member->occupation }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Source:</td>
                    <td class="detail-value">{{ $member->source ?? 'Not specified' }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Interests:</td>
                    <td class="detail-value">{{ $member->interest }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Registration Date:</td>
                    <td class="detail-value">{{ $member->created_at->format('F j, Y \a\t g:i a') }}</td>
                </tr>
            </table>
            
            <a href="{{ route('admin.members.index') }}" class="action-button">View in Admin Panel</a>
        </div>
        
        <div class="email-footer">
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Curated-By k. All rights reserved.</p>
        </div>
    </div>
</body>
</html>