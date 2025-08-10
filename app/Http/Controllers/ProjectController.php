<?php

namespace App\Http\Controllers;

use App\Filters\ProjectFilter;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource with optimization for large datasets
     */
    public function index(Request $request)
    {

        $query = $this->buildProjectsQuery($request);
        $query = new ProjectFilter($request)->apply($query);



        $projects = $query->paginate(12); // 12 projects per page for nice grid layout


        return view('projects.index', compact('projects'));
    }

    /**
     * Build the base query with proper relationships and constraints
     */
    private function buildProjectsQuery(Request $request): Builder
    {

        $query = Project::where('user_id', auth()->id());


        $query->with([
            'user:id,name', // Only load id,name fields from users table (reduces memory)
            'tasks' => function ($q) {
                // Count tasks without loading all task data
                $q->select('project_id')
                    ->selectRaw('COUNT(*) as total')
                    ->groupBy('project_id');
            }
        ]);

        return $query;
    }

    /**
     * Apply various filters to the query
     */

    /**
     * Store method with optimizations
     */
    public function store(Request $request)
    {
        // Only authorize if user is authenticated
        $this->authorize('create', Project::class);

        // validate() - validates input and returns only validated data
        // This prevents mass assignment vulnerabilities
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000', // Added max length for performance
            'status' => 'nullable|in:active,inactive,completed', // Enum validation
        ]);

        // create() - Mass assignment method that creates and saves record in one step
        // Internally calls new Model(), fill(), and save()
        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'user_id' => auth()->id(),
        ]);

        // Redirect with success message
        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }


    /**
     * Update method
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|in:active,inactive,completed',
        ]);

        // update() - Updates only specified fields, more efficient than save()
        // Only updates changed fields (Laravel tracks dirty attributes)
        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
    }

    /**
     * Delete method
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        // delete() - Soft delete if using SoftDeletes trait, hard delete otherwise
        // For hard delete, you can use forceDelete()
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }

    /**
     * Bulk operations for handling multiple records efficiently
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'project_ids' => 'required|array|min:1',
            'project_ids.*' => 'exists:projects,id'
        ]);

        // whereIn() - Efficient way to delete multiple records in single query
        // Much better than looping through individual delete() calls
        Project::whereIn('id', $validated['project_ids'])
            ->where('user_id', auth()->id()) // Security: only user's projects
            ->delete();

        return redirect()->route('projects.index')->with(
            'success',
            count($validated['project_ids']) . ' projects deleted successfully!'
        );
    }
    /**
     * Show method with relationship loading and task management
     */
    public function show(Project $project)
    {
        // Ensure user can only see their own projects
        $this->authorize('view', $project);

        // Load project with tasks grouped by status
        $project->load([
            'user:id,name,email',
            'tasks' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }
        ]);

        // Group tasks by status for kanban-style display
        $tasksByStatus = $project->tasks->groupBy('status');

        return view('projects.show', compact('project', 'tasksByStatus'));
    }

    /**
     * Store a new task for the project
     */
    public function storeTask(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date|after:today',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $project->tasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
            'status' => $validated['status'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task created successfully!');
    }

    /**
     * Update task status via AJAX for drag and drop
     */
    public function updateTaskStatus(Request $request, Project $project, Task $task)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $task->update(['status' => $validated['status']]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Task status updated!']);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task status updated!');
    }

    /**
     * Update existing task
     */
    public function updateTask(Request $request, Project $project, Task $task)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $task->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Delete a task
     */
    public function destroyTask(Project $project, Task $task)
    {
        $this->authorize('update', $project);

        $task->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task deleted successfully!');
    }
}