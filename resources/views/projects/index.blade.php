<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Projects Dashboard') }}
        </h2>
    </x-slot>

    <div class="container mx-auto py-8 px-4">

        <!-- Add Project Form - Collapsible for better UX -->
        <div class="mb-8">
            <button id="toggleForm"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                <span id="formToggleText">+ Add New Project</span>
            </button>

            <div id="projectForm" class="hidden mt-4 bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Create New Project</h3>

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

                <form method="POST" action="{{ route('projects.store') }}"
                    class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Project Name
                            *</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required maxlength="255">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed
                            </option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="description"
                            class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="3" maxlength="1000"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            class="bg-indigo-600 text-white py-2 px-6 rounded-md hover:bg-indigo-700 transition duration-200">
                            Create Project
                        </button>
                        <button type="button" onclick="document.getElementById('projectForm').classList.add('hidden')"
                            class="ml-2 bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 transition duration-200">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Filters & Search Section -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold mb-4">Filter Projects</h3>

            <form method="GET" action="{{ route('projects.index') }}"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <!-- Search Input -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Search projects..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>





                <!-- Sort Options -->
                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                    <select name="sort" id="sort"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Date
                            Created</option>
                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name</option>
                        <option value="updated_at" {{ request('sort') === 'updated_at' ? 'selected' : '' }}>Last
                            Updated</option>
                    </select>
                </div>

                <!-- Sort Direction -->
                <div>
                    <label for="direction" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <select name="direction" id="direction"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="desc" {{ request('direction') === 'desc' ? 'selected' : '' }}>Newest First
                        </option>
                        <option value="asc" {{ request('direction') === 'asc' ? 'selected' : '' }}>Oldest First
                        </option>
                    </select>
                </div>

                <!-- Filter Buttons -->
                <div class="lg:col-span-2 flex items-end space-x-2">
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        Apply Filters
                    </button>
                    <a href="{{ route('projects.index') }}"
                        class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 transition duration-200">
                        Clear All
                    </a>
                </div>
            </form>
        </div>

        <!-- Results Summary -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Projects</h2>
                <p class="text-gray-600">
                    Showing {{ $projects->firstItem() ?? 0 }} to {{ $projects->lastItem() ?? 0 }}
                    of {{ $projects->total() }} results
                    @if (request('search'))
                        for "<strong>{{ request('search') }}</strong>"
                    @endif
                </p>
            </div>

            <!-- Pagination Info -->
            <div class="text-sm text-gray-600">
                Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}
            </div>
        </div>

        <!-- Projects Grid -->
        @if ($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                @foreach ($projects as $project)
                    <div
                        class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <!-- Project Header with Status -->
                        <div
                            class="bg-gradient-to-r 
                            @if ($project->status === 'completed') from-green-500 to-green-600
                            @elseif($project->status === 'inactive') from-gray-500 to-gray-600
                            @else from-indigo-500 to-purple-600 @endif p-4">
                            <div class="flex justify-between items-start">
                                <h3 class="text-white font-bold text-lg truncate flex-1">{{ $project->name }}</h3>
                                <span
                                    class="ml-2 px-2 py-1 bg-white bg-opacity-20 rounded text-xs text-white uppercase tracking-wide">
                                    {{ $project->status ?? 'active' }}
                                </span>
                            </div>
                            <p class="text-indigo-100 text-sm mt-1">
                                Created {{ $project->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Project Body -->
                        <div class="p-4">
                            @if ($project->description)
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    {{ Str::limit($project->description, 100) }}
                                </p>
                            @else
                                <p class="text-gray-400 text-sm mb-4 italic">No description provided</p>
                            @endif

                            <!-- Project Stats -->
                            <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $project->tasks[0]->total ?? 0 }} tasks
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $project->user ?? 'No owner' }}
                                </span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <a href="{{ route('projects.show', $project) }}"
                                    class="flex-1 bg-indigo-600 text-white text-center py-2 px-3 rounded text-sm hover:bg-indigo-700 transition duration-200">
                                    View
                                </a>
                                <a href="{{ route('projects.edit', $project) }}"
                                    class="flex-1 bg-gray-600 text-white text-center py-2 px-3 rounded text-sm hover:bg-gray-700 transition duration-200">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('projects.destroy', $project) }}"
                                    class="flex-1"
                                    onsubmit="return confirm('Are you sure you want to delete this project?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full bg-red-600 text-white py-2 px-3 rounded text-sm hover:bg-red-700 transition duration-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="flex justify-center">
                {{ $projects->links('pagination::tailwind') }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2-2H5a2 2 0 01-2-2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">
                    @if (request()->hasAny(['search', 'status', 'created_from', 'created_to']))
                        No projects match your filters
                    @else
                        No projects found
                    @endif
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    @if (request()->hasAny(['search', 'status', 'created_from', 'created_to']))
                        Try adjusting your search criteria or <a href="{{ route('projects.index') }}"
                            class="text-indigo-600 hover:text-indigo-800">clear all filters</a>.
                    @else
                        Get started by creating your first project.
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- JavaScript for Form Toggle -->
    <script>
        document.getElementById('toggleForm').addEventListener('click', function() {
            const form = document.getElementById('projectForm');
            const toggleText = document.getElementById('formToggleText');

            if (form.classList.contains('hidden')) {
                form.classList.remove('hidden');
                toggleText.textContent = '− Cancel';
            } else {
                form.classList.add('hidden');
                toggleText.textContent = '+ Add New Project';
            }
        });

        // Auto-submit form when filters change (optional UX improvement)
        document.querySelectorAll('#search, select[name="status"], input[type="date"]').forEach(function(element) {
            element.addEventListener('change', function() {
                // Optional: Auto-submit form when filters change
                // this.form.submit();
            });
        });
    </script>
</x-app-layout>
