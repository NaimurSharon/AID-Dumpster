<!DOCTYPE html>
<html>
<head>
    <title>New Concierge Request</title>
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
            background-color: #b6a08a; /* Taupe color */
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
            background-color: #b6a08a; /* Taupe color */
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
            <h1>New Concierge Request</h1>
        </div>
        
        <div class="email-content">
            <p class="intro-text">A new concierge service request has been submitted. Here are the details:</p>
            
            <table class="details-table">
                <tr>
                    <td class="detail-label">Client Name:</td>
                    <td class="detail-value">{{ $request->name }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Email:</td>
                    <td class="detail-value">{{ $request->email }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Phone:</td>
                    <td class="detail-value">{{ $request->phone }}</td>
                </tr>
                <tr>
                    <td class="detail-label">Preferred Date:</td>
                    <td class="detail-value">
                        @if($request->preferred_date)
                            {{ \Carbon\Carbon::parse($request->preferred_date)->format('F j, Y') }}
                        @else
                            Flexible
                        @endif
                    </td>
                </tr>
                <!--<tr>-->
                <!--    <td class="detail-label">Number of Guests:</td>-->
                <!--    <td class="detail-value">{{ $request->guest_count }}</td>-->
                <!--</tr>-->
                <tr>
                    <td class="detail-label">Budget Range:</td>
                    <td class="detail-value">
                        @switch($request->budget_range)
                            @case('500-1000')
                                $500 - $1,000
                                @break
                            @case('1000-2500')
                                $1,000 - $2,500
                                @break
                            @case('2500-5000')
                                $2,500 - $5,000
                                @break
                            @case('5000+')
                                $5,000+
                                @break
                            @default
                                Flexible
                        @endswitch
                    </td>
                </tr>
                <tr>
                    <td class="detail-label">Requirements:</td>
                    <td class="detail-value">{{ $request->requirements }}</td>
                </tr>
            </table>
            
            <a href="{{ route('admin.concierge.index') }}" class="action-button">View Request in Dashboard</a>
        </div>
        
        <div class="email-footer">
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Curated-By k. All rights reserved.</p>
        </div>
    </div>
</body>
</html>