<!DOCTYPE html>
<html>
<head>
    <title>Project Awarded to Someone else</title>
    <style>
        .header {
            background-color: #4f46e5;
            padding: 30px 0;
            text-align: center;
            color: white;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 30px;
            background-color: #f9fafb;
        }
        .project-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .cta-button {
            background-color: #4f46e5;
            color: white !important;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }
    </style>
</head>
    <body>
        <div class="header">
            <h1>Project Update: {{ $project->title }}</h1>
        </div>
        
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            <p>Unfortunately, The project "<strong>{{ $project->title }}</strong>" was awarded to another Contractor.. Worry not! We have thousands of jobs listed you can choose from and send a new Proposal..</p>
        
            <!--<div class="project-card">-->
            <!--    <h3 style="margin-top: 0;">Project Snapshot</h3>-->
            <!--    <p><strong>Budget:</strong> {{ $project->budget }}</p>-->
            <!--    <p><strong>Timeline:</strong> {{ $project->timeline }}</p>-->
            <!--    <p><strong>Category:</strong> {{ $project->category->name ?? 'General' }}</p>-->
            <!--</div>-->
        
        
            <p style="text-align: center; margin: 30px 0;">
                <a href="https://servicesbillboard.com/projects" class="cta-button">
                    Explore New Opportunities
                </a>
            </p>
        
            <p>This isn't the end of the road! Many great opportunities await you on our platform.</p>
            <p>Remember, persistence is key in finding the perfect project match. We've seen many contractors find their ideal clients after a few attempts!</p>
        
            <p>Warm regards,<br>
            <strong>The {{ setting('app_name') }} Team</strong></p>
        </div>
    </body>
</html>