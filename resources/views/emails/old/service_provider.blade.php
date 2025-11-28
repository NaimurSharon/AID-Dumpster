<!DOCTYPE html>
<html>
<head>
    <title>New Service Provider Application</title>
    <style type="text/css">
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

        .email-content {
            padding: 30px;
        }

        .intro-text {
            font-size: 16px;
            margin-bottom: 25px;
            color: #555555;
        }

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
            <h1>New Service Provider Application</h1>
        </div>

        <div class="email-content">
            <div style="text-align: center; margin-bottom: 25px;">
                <img src="https://www.gravatar.com/avatar/{{ md5(strtolower(trim($provider->email))) }}?s=200&d=mp" 
                     style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #4a6ee0;">
            </div>
            <p class="intro-text">A new service provider has submitted an application. Here are the details:</p>

            <table class="details-table">
                <tr>
                    <td class="detail-label">Business Name:</td>
                    <td class="detail-value">{{ $provider->business_name }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Contact Person:</td>
                    <td class="detail-value">{{ $provider->contact_person }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Email:</td>
                    <td class="detail-value">{{ $provider->email }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Phone:</td>
                    <td class="detail-value">{{ $provider->phone }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Business Type:</td>
                    <td class="detail-value">{{ $provider->business_type }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Service Type:</td>
                    <td class="detail-value">{{ $provider->service_type }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Experience:</td>
                    <td class="detail-value">{{ $provider->high_net_worth_experience }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Portfolio:</td>
                    <td class="detail-value">
                        @if($provider->portfolio)
                            <a href="{{ $provider->portfolio }}" target="_blank">View Portfolio</a>
                        @else
                            Not provided
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="detail-label">Description:</td>
                    <td class="detail-value">{{ $provider->desc }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Application Date:</td>
                    <td class="detail-value">{{ $provider->created_at->format('F j, Y \a\t g:i a') }}</td>
                </tr>
            </table>

            <a href="{{ route('admin.providers') }}" class="action-button">View in Admin Panel</a>
        </div>

        <div class="email-footer">
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Curated-By k. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
