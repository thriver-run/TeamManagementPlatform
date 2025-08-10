<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $project->name }} - Project Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .drag-over {
            background-color: #e0f2fe !important;
            border: 2px dashed #0284c7 !important;
        }

        .dragging {
            opacity: 0.5;
            transform: rotate(5deg);
        }

        .task-card {
            transition: all 0.3s ease;
        }

        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .priority-urgent {
            border-left: 4px solid #dc2626;
        }

        .priority-high {
            border-left: 4px solid #ea580c;
        }

        .priority-medium {
            border-left: 4px solid #ca8a04;
        }

        .priority-low {
            border-left: 4px solid #16a34a;
        }

        .status-pending {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }

        .status-in_progress {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        }

        .status-completed {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        }

        .status-cancelled {
            background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto py-8 px-4">
        <!-- Project Header -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $project->name }}</h1>
                    <p class="text-gray-600">{{ $project->description ?? 'No description provided' }}</p>
                    <div class="flex items-center mt-4 space-x-4 text-sm text-gray-500">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Owner: {{ $project->user->name }}
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M8 7V3a4 4 0 118 0v4a1 1 0 001 1h2a1 1 0 011 1v9a1 1 0 01-1 1H3a1 1 0 01-1-1V9a1 1 0 011-1h2a1 1 0 001-1z" />
                            </svg>
                            Created: {{ $project->created_at->format('M j, Y') }}
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $project->tasks->count() }} total tasks
                        </span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('projects.edit', $project) }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Edit Project
                    </a>
                    <a href="{{ route('projects.index') }}"
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        Back to Projects
                    </a>
                </div>
            </div>
        </div>

        <!-- Add Task Form -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <button id="toggleTaskForm"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                <span id="taskFormToggleText">+ Add New Task</span>
            </button>

            <div id="taskForm" class="hidden mt-4">
                <h3 class="text-xl font-bold mb-4">Create New Task</h3>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('projects.tasks.store', $project) }}"
                    class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Task Title *</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            maxlength="255"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority *</label>
                        <select name="priority" id="priority" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                        <select name="status" id="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>In
                                Progress</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                        <input type="datetime-local" name="due_date" id="due_date" value="{{ old('due_date') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="description"
                            class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="3" maxlength="1000"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-700 transition">
                            Create Task
                        </button>
                        <button type="button" onclick="document.getElementById('taskForm').classList.add('hidden')"
                            class="ml-2 bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kanban Board -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            @php
                $statusConfig = [
                    'pending' => ['title' => 'Pending', 'color' => 'gray', 'icon' => '⏳'],
                    'in_progress' => ['title' => 'In Progress', 'color' => 'blue', 'icon' => '🚧'],
                    'completed' => ['title' => 'Completed', 'color' => 'green', 'icon' => '✅'],
                    'cancelled' => ['title' => 'Cancelled', 'color' => 'red', 'icon' => '❌'],
                ];
            @endphp

            @foreach ($statusConfig as $status => $config)
                <div class="bg-white rounded-lg shadow-lg">
                    <!-- Status Header -->
                    <div class="bg-{{ $config['color'] }}-600 text-white p-4 rounded-t-lg">
                        <h3 class="font-bold text-lg flex items-center">
                            <span class="mr-2">{{ $config['icon'] }}</span>
                            {{ $config['title'] }}
                            <span class="ml-2 bg-white bg-opacity-20 px-2 py-1 rounded text-sm">
                                {{ $tasksByStatus->get($status, collect())->count() }}
                            </span>
                        </h3>
                    </div>

                    <!-- Task Drop Zone -->
                    <div class="task-column min-h-96 p-4 space-y-3" data-status="{{ $status }}">
                        @forelse ($tasksByStatus->get($status, []) as $task)
                            <div class="task-card priority-{{ $task->priority }} bg-white rounded-lg shadow-md p-4 cursor-move border-l-4"
                                draggable="true" data-task-id="{{ $task->id }}">

                                <!-- Task Header -->
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-semibold text-gray-800 flex-1 pr-2">{{ $task->title }}</h4>
                                    <div class="flex space-x-1">
                                        <button onclick="editTask({{ $task->id }})"
                                            class="text-blue-600 hover:text-blue-800 text-xs">
                                            ✏️
                                        </button>
                                        <form method="POST"
                                            action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                            class="inline" onsubmit="return confirm('Delete this task?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 text-xs">🗑️</button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Task Description -->
                                @if ($task->description)
                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                        {{ Str::limit($task->description, 100) }}</p>
                                @endif

                                <!-- Task Meta -->
                                <div class="flex justify-between items-center text-xs text-gray-500">
                                    <span
                                        class="priority-badge px-2 py-1 rounded uppercase font-medium
                                        @if ($task->priority === 'urgent') bg-red-100 text-red-800
                                        @elseif($task->priority === 'high') bg-orange-100 text-orange-800
                                        @elseif($task->priority === 'medium') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ $task->priority }}
                                    </span>
                                    @if ($task->due_date)
                                        <span
                                            class="flex items-center {{ $task->due_date->isPast() && $task->status !== 'completed' ? 'text-red-600 font-semibold' : '' }}">
                                            📅 {{ $task->due_date->format('M j') }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Task Footer -->
                                <div class="mt-3 pt-2 border-t border-gray-100 text-xs text-gray-400">
                                    Created {{ $task->created_at->diffForHumans() }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-400">
                                <div class="text-4xl mb-2">📋</div>
                                <p>No {{ strtolower($config['title']) }} tasks</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div id="editTaskModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
            <h3 class="text-xl font-bold mb-4">Edit Task</h3>
            <form id="editTaskForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Task Title *</label>
                    <input type="text" name="title" id="editTitle" required maxlength="255"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Priority *</label>
                    <select name="priority" id="editPriority" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select name="status" id="editStatus" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                    <input type="datetime-local" name="due_date" id="editDueDate"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" id="editDescription" rows="3" maxlength="1000"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex space-x-2">
                    <button type="submit"
                        class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 transition">
                        Update Task
                    </button>
                    <button type="button" onclick="closeEditModal()"
                        class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle task form
        document.getElementById('toggleTaskForm').addEventListener('click', function() {
            const form = document.getElementById('taskForm');
            const toggleText = document.getElementById('taskFormToggleText');

            if (form.classList.contains('hidden')) {
                form.classList.remove('hidden');
                toggleText.textContent = '− Cancel';
            } else {
                form.classList.add('hidden');
                toggleText.textContent = '+ Add New Task';
            }
        });

        // Drag and Drop functionality
        let draggedElement = null;

        document.querySelectorAll('.task-card').forEach(card => {
            card.addEventListener('dragstart', function(e) {
                draggedElement = this;
                this.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            });

            card.addEventListener('dragend', function() {
                this.classList.remove('dragging');
                draggedElement = null;
            });
        });

        document.querySelectorAll('.task-column').forEach(column => {
            column.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                this.classList.add('drag-over');
            });

            column.addEventListener('dragleave', function() {
                this.classList.remove('drag-over');
            });

            column.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('drag-over');

                if (draggedElement) {
                    const newStatus = this.dataset.status;
                    const taskId = draggedElement.dataset.taskId;

                    // Move element to new column
                    this.appendChild(draggedElement);

                    // Update status via AJAX
                    updateTaskStatus(taskId, newStatus);
                }
            });
        });

        function updateTaskStatus(taskId, newStatus) {
            fetch(`{{ route('projects.show', $project) }}/tasks/${taskId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        showNotification('Task status updated successfully!', 'success');
                    } else {
                        showNotification('Error updating task status', 'error');
                        location.reload(); // Reload on error
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error updating task status', 'error');
                    location.reload();
                });
        }

        // Task edit functionality
        function editTask(taskId) {
            // You would typically fetch task data via AJAX here
            // For now, we'll show the modal and you can populate with PHP data
            document.getElementById('editTaskModal').classList.remove('hidden');
            document.getElementById('editTaskForm').action = `{{ route('projects.show', $project) }}/tasks/${taskId}`;
        }

        function closeEditModal() {
            document.getElementById('editTaskModal').classList.add('hidden');
        }

        // Notification system
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg text-white transition-all duration-300 ${
                type === 'success' ? 'bg-green-600' : 'bg-red-600'
            }`;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Close modal when clicking outside
        document.getElementById('editTaskModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    </script>
</body>

</html>
