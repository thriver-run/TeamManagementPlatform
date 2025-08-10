<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $taskTitles = [
            'Design database schema',
            'Implement user authentication',
            'Create API endpoints',
            'Write unit tests',
            'Setup deployment pipeline',
            'Optimize database queries',
            'Fix security vulnerabilities',
            'Update documentation',
            'Refactor legacy code',
            'Implement caching layer',
            'Setup monitoring system',
            'Create user interface',
            'Integrate third-party services',
            'Perform code review',
            'Deploy to production',
            'Setup backup system',
            'Implement search functionality',
            'Add error handling',
            'Optimize performance',
            'Configure load balancer',
            'Setup SSL certificates',
            'Create admin dashboard',
            'Implement data validation',
            'Add logging system',
            'Setup email notifications',
            'Create mobile responsive design',
            'Implement file upload feature',
            'Add data export functionality',
            'Setup automated testing',
            'Create user onboarding flow'
        ];

        $descriptions = [
            'This task requires careful planning and attention to detail to ensure proper implementation.',
            'Critical component that needs to be implemented with security best practices in mind.',
            'Essential feature for the project success, requires thorough testing and validation.',
            'Important task that will improve overall system performance and user experience.',
            'Technical implementation task that requires deep understanding of the system architecture.',
            'User-facing feature that needs to be intuitive and accessible across all devices.',
            'Backend optimization task focused on improving system efficiency and scalability.',
            'Quality assurance task ensuring code meets all requirements and standards.',
            'Documentation and maintenance task to keep the system up-to-date and well-documented.',
            'Integration task that requires coordination with external systems and services.',
        ];

        $statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        $priorities = ['low', 'medium', 'high', 'urgent'];

        $createdAt = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'title' => fake()->randomElement($taskTitles),
            'description' => fake()->randomElement($descriptions),
            'status' => fake()->randomElement($statuses),
            'priority' => fake()->randomElement($priorities),
            'due_date' => fake()->optional(0.7)->dateTimeBetween('now', '+6 months'), // 70% have due dates
            'user_id' => null, // Will be set in seeder
            'project_id' => null, // Will be set in seeder
            'created_at' => $createdAt,
            'updated_at' => fake()->dateTimeBetween($createdAt, 'now'),
        ];
    }

    /**
     * Create a completed task
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'completed',
            'due_date' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * Create an overdue task
     */
    public function overdue(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => fake()->randomElement(['pending', 'in_progress']),
            'due_date' => fake()->dateTimeBetween('-3 months', '-1 day'),
            'priority' => fake()->randomElement(['high', 'urgent']),
        ]);
    }

    /**
     * Create a high priority task
     */
    public function highPriority(): static
    {
        return $this->state(fn(array $attributes) => [
            'priority' => fake()->randomElement(['high', 'urgent']),
            'status' => fake()->randomElement(['pending', 'in_progress']),
        ]);
    }
}