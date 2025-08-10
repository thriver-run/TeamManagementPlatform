<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any projects.
     * This controls access to the index page
     */
    public function viewAny(?User $user): bool
    {
        // For learning: allow anyone to view projects list
        // In production: return $user !== null;
        return true;
    }

    /**
     * Determine whether the user can view the specific project.
     * This controls access to the show page
     */
    public function view(?User $user, Project $project): bool
    {
        // For learning: allow viewing any project
        // In production: return $user && ($user->id === $project->user_id || $user->isAdmin());

        // Log for debugging
        Log::info('ProjectPolicy view called', [
            'user_id' => $user?->id,
            'project_id' => $project->id,
            'project_owner' => $project->user_id
        ]);

        return true; // Allow for learning
    }

    /**
     * Determine whether the user can create projects.
     * Note: Method name should be 'create', not 'store'
     */
    public function create(?User $user): bool
    {
        // Log for debugging
        Log::info('ProjectPolicy create called', [
            'user_id' => $user?->id,
            'user_exists' => $user !== null
        ]);

        // For learning: allow creation even without authentication
        // In production: return $user !== null;
        return $user !== null;
    }

    /**
     * Determine whether the user can update the specific project.
     */
    public function update(?User $user, Project $project): bool
    {
        // Log for debugging
        Log::info('ProjectPolicy update called', [
            'user_id' => $user?->id,
            'project_id' => $project->id,
            'project_owner' => $project->user_id,
            'is_owner' => $user && $user->id === $project->user_id
        ]);

        // Only project owner or admin can update
        if (!$user) {
            return false; // Must be authenticated
        }

        // Check if user owns the project
        if ($user->id === $project->user_id) {
            return true;
        }

        // Check if user is admin (assuming you have a role system)
        // if ($user->hasRole('admin')) {
        //     return true;
        // }

        return false;
    }

    /**
     * Determine whether the user can delete the specific project.
     */
    public function delete(?User $user, Project $project): bool
    {
        // Log for debugging
        Log::info('ProjectPolicy delete called', [
            'user_id' => $user?->id,
            'project_id' => $project->id,
            'project_owner' => $project->user_id,
            'is_owner' => $user && $user->id === $project->user_id
        ]);

        // Only project owner or admin can delete
        if (!$user) {
            return false; // Must be authenticated
        }

        // Check if user owns the project
        if ($user->id === $project->user_id) {
            return true;
        }

        // Check if user is admin (assuming you have a role system)
        // if ($user->hasRole('admin')) {
        //     return true;
        // }

        return false;
    }

    /**
     * Determine whether the user can restore the specific project.
     * Used when using SoftDeletes
     */
    public function restore(?User $user, Project $project): bool
    {
        // Only project owner or admin can restore
        if (!$user) {
            return false;
        }

        return $user->id === $project->user_id;
        // || $user->hasRole('admin'); // Uncomment if you have admin roles
    }

    /**
     * Determine whether the user can permanently delete the project.
     * Used when using SoftDeletes
     */
    public function forceDelete(?User $user, Project $project): bool
    {
        // Only admins should be able to permanently delete
        // return $user && $user->hasRole('admin');

        // For learning: same as delete
        return $this->delete($user, $project);
    }

    /**
     * Custom policy method: Check if user can manage project (update/delete)
     * This is a convenience method you can use in controllers
     */
    public function manage(?User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    /**
     * Custom policy method: Check if user can view project details
     * Useful for showing/hiding sensitive information
     */
    public function viewDetails(?User $user, Project $project): bool
    {
        // Project owner and collaborators can see details
        if ($user && $user->id === $project->user_id) {
            return true;
        }

        // If you have a collaborators system:
        // if ($user && $project->collaborators()->where('user_id', $user->id)->exists()) {
        //     return true;
        // }

        // Public projects can be viewed by anyone
        // return $project->is_public ?? false;

        return true; // For learning
    }

    /**
     * Custom policy method: Check if user can add collaborators to project
     */
    public function addCollaborators(?User $user, Project $project): bool
    {
        // Only project owner can add collaborators
        return $user && $user->id === $project->user_id;
    }

    /**
     * Custom policy method: Bulk operations
     */
    public function bulkDelete(?User $user): bool
    {
        // Only authenticated users can perform bulk operations
        return $user !== null;
    }

    /**
     * Custom policy method: Export projects
     */
    public function export(?User $user): bool
    {
        // Users can only export their own projects
        return $user !== null;
    }

}