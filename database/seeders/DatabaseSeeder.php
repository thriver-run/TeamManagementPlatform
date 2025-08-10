<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks for better performance
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing data
        $this->command->info('Clearing existing data...');
        Task::truncate();
        Project::truncate();
        User::truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Starting database seeding...');

        // Step 1: Create Admin User
        $this->command->info('Creating admin user...');
        $admin = User::factory()->admin()->create();
        $this->command->info("Admin created with ID: {$admin->id}");

        // Step 2: Create Special User with Projects and Tasks
        $this->command->info('Creating project owner user...');
        $projectOwner = User::factory()->withProjects()->create();
        $this->command->info("Project owner created with ID: {$projectOwner->id}");

        // Step 3: Create 100 Projects for the Project Owner
        $this->command->info('Creating 100 projects for project owner...');
        $projects = [];

        // Use chunk creation for better memory management
        $this->createProjectsInChunks($projectOwner->id, 100, $projects);
        $this->command->info('Projects created successfully');

        // Step 4: Create 10 Tasks per Project (1000 total tasks)
        $this->command->info('Creating tasks for projects...');
        $this->createTasksForProjects($projects, $projectOwner->id);
        $this->command->info('Tasks created successfully');

        // Step 5: Create remaining ~999,998 users in chunks
        $this->command->info('Creating remaining users (this will take a while)...');
        $this->createRemainingUsers(1000);

        $this->command->info('Database seeding completed successfully!');
        $this->printSummary();
    }

    /**
     * Create projects in chunks for better memory management
     */
    private function createProjectsInChunks(int $userId, int $totalProjects, array &$projects): void
    {
        $chunkSize = 20; // Create 20 projects at a time
        $chunks = ceil($totalProjects / $chunkSize);

        for ($i = 0; $i < $chunks; $i++) {
            $currentChunkSize = min($chunkSize, $totalProjects - ($i * $chunkSize));

            $chunkProjects = Project::factory()
                ->count($currentChunkSize)
                ->create(['user_id' => $userId]);

            // Store project IDs for task creation
            $projects = array_merge($projects, $chunkProjects->pluck('id')->toArray());

            $this->command->info("Created projects: " . (($i + 1) * $chunkSize) . "/{$totalProjects}");

            // Optional: Add small delay to prevent overwhelming the database
            if ($i % 5 === 0) {
                usleep(100000); // 0.1 second delay every 5 chunks
            }
        }
    }

    /**
     * Create tasks for all projects
     */
    private function createTasksForProjects(array $projectIds, int $userId): void
    {
        $totalTasks = count($projectIds) * 10; // 10 tasks per project
        $tasksCreated = 0;

        foreach ($projectIds as $projectId) {
            // Create 10 tasks for this project
            Task::factory()
                ->count(10)
                ->create([
                    'project_id' => $projectId,
                    'user_id' => $userId,
                ]);

            $tasksCreated += 10;

            if ($tasksCreated % 100 === 0) {
                $this->command->info("Created tasks: {$tasksCreated}/{$totalTasks}");
            }
        }
    }

    /**
     * Create remaining users in large chunks for optimal performance
     */
    private function createRemainingUsers(int $remainingUsers): void
    {
        $chunkSize = 10000; // Create 10k users at a time for optimal performance
        $chunks = ceil($remainingUsers / $chunkSize);

        // Prepare bulk insert data
        for ($i = 0; $i < $chunks; $i++) {
            $currentChunkSize = min($chunkSize, $remainingUsers - ($i * $chunkSize));

            // Use raw bulk insert for maximum performance
            $this->bulkInsertUsers($currentChunkSize);

            $created = ($i + 1) * $chunkSize;
            if ($created > $remainingUsers)
                $created = $remainingUsers;

            $this->command->info("Created users: {$created}/{$remainingUsers}");

            // Memory cleanup
            if ($i % 10 === 0) {
                gc_collect_cycles();
            }
        }
    }

    /**
     * Bulk insert users for maximum performance
     */
    private function bulkInsertUsers(int $count): void
    {
        $users = [];
        $now = now();
        $hashedPassword = Hash::make('password');

        for ($i = 0; $i < $count; $i++) {
            $users[] = [
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'email_verified_at' => $now,
                'password' => $hashedPassword,
                'role' => 'customer',
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // Insert in batches of 1000 to avoid memory issues
            if (count($users) >= 1000) {
                DB::table('users')->insert($users);
                $users = [];
            }
        }

        // Insert remaining users
        if (!empty($users)) {
            DB::table('users')->insert($users);
        }
    }

    /**
     * Print seeding summary
     */
    private function printSummary(): void
    {
        $userCount = User::count();
        $projectCount = Project::count();
        $taskCount = Task::count();

        $this->command->info('');
        $this->command->info('=== SEEDING SUMMARY ===');
        $this->command->info("Users created: {$userCount}");
        $this->command->info("Projects created: {$projectCount}");
        $this->command->info("Tasks created: {$taskCount}");
        $this->command->info('');
        $this->command->info('Special accounts:');
        $this->command->info('- Admin: admin@example.com (password: password)');
        $this->command->info('- Project Owner: projectowner@example.com (password: password)');
        $this->command->info('');
        $this->command->info('Data distribution:');
        $this->command->info('- 1 Admin user (no projects)');
        $this->command->info('- 1 Project owner with 100 projects (1000 tasks total)');
        $this->command->info('- ~999,998 Regular users (no projects or tasks)');
    }
}