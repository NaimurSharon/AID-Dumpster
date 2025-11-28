<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    public function view(User $user, Project $project)
    {
        return $user->id === $project->user_id || $user->isAdmin();
    }

    public function create(User $user)
    {
        return $user->hasRole('consumer');
    }

    public function update(User $user, Project $project)
    {
        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project)
    {
        return $user->id === $project->user_id || $user->isAdmin();
    }

    public function bid(User $user, Project $project)
    {
        return $user->isContractor() && $project->status === 'posted';
    }
}