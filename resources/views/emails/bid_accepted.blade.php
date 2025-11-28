<!DOCTYPE html>
<html>
<head>
    <title>Bid Accepted</title>
    <style>
        .celebration-header {
            background: linear-gradient(135deg, #4f46e5, #10b981);
            padding: 40px 0;
            text-align: center;
            color: white;
            border-radius: 8px 8px 0 0;
            position: relative;
            overflow: hidden;
        }
        .confetti {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            text-align: center;
            font-size: 24px;
            opacity: 0.3;
        }
        .content {
            padding: 30px;
            background-color: #f9fafb;
            font-family: Arial, sans-serif;
        }
        .project-highlights {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid #4f46e5;
        }
        .proposal-excerpt {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }
        .action-button {
            background: linear-gradient(135deg, #4f46e5, #10b981);
            color: white !important;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="celebration-header">
        <div class="confetti">🎉</div>
        <h1 style="margin: 0; position: relative;">Congratulations, {{ $user->name }}!</h1>
        <p style="margin: 10px 0 0; position: relative;">Your proposal has been accepted!</p>
    </div>

    <div class="content">
        <p>We're thrilled to inform you that the client has selected your bid for:</p>
        <h2 style="color: #4f46e5; margin-top: 0;">{{ $project->title }}</h2>

        <div class="project-highlights">
            <h3 style="margin-top: 0; color: #4f46e5;">Project Details</h3>
            <p><strong>📅 Timeline:</strong> {{ $project->timeline }}</p>
            <p><strong>💰 Budget:</strong> {{ $project->budget }}</p>
            <p><strong>📝 Description:</strong> {{ \Illuminate\Support\Str::limit($project->description, 200) }}</p>
        </div>

        <!--<div class="proposal-excerpt">-->
        <!--    <h4 style="margin-top: 0; color: #10b981;">Your Winning Proposal</h4>-->
        <!--    <p>{{ \Illuminate\Support\Str::limit($bid->proposal, 200) }}</p>-->
        <!--</div>-->

        <p style="text-align: center; margin: 25px 0;">
            <a href="{{ route('projects.show', $project) }}" class="action-button">
                View Project Details
            </a>
        </p>

        <p><strong>Next Steps:</strong></p>
        <ol>
            <li>The client may contact you shortly to discuss project details</li>
            <li>Ensure your availability matches the project timeline</li>
            <li>Review all project requirements carefully</li>
        </ol>

        <p>This is a fantastic opportunity to showcase your skills and build your reputation!</p>

        <p>Warmest congratulations,<br>
        <strong>The {{ setting('app_name') }} Team</strong></p>
    </div>
</body>
</html>