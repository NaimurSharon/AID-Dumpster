<?php

namespace App\Observers;

use App\Models\Project;
use App\Notifications\NewProjectPosted;

class ProjectObserver
{
    public function created(Project $project)
    {
        // Notify matching contractors when a new project is posted
        if ($project->status === 'posted') {
            $contractors = ContractorProfile::whereHas('services', function($q) use ($project) {
                $q->where('category_id', $project->category_id);
            })->get();
            
            foreach ($contractors as $contractor) {
                $contractor->user->notify(new NewProjectPosted($project));
            }
        }
    }

    public function updated(Project $project)
    {
        // Notify user when project status changes
        if ($project->isDirty('status')) {
            // Send notification based on status change
        }
    }
}