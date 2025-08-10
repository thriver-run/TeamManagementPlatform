<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $projectNames = [
            'E-commerce Platform',
            'Mobile Banking App',
            'Social Media Dashboard',
            'Inventory Management System',
            'Customer Support Portal',
            'Data Analytics Platform',
            'Learning Management System',
            'Project Management Tool',
            'Marketing Automation Suite',
            'Content Management System',
            'API Gateway Service',
            'Microservices Architecture',
            'Cloud Migration Project',
            'Security Audit System',
            'Performance Monitoring Tool',
            'User Authentication Service',
            'Payment Processing System',
            'Real-time Chat Application',
            'Document Management System',
            'Business Intelligence Dashboard'
        ];

        $descriptions = [
            'A comprehensive solution for modern business needs with advanced features and scalability.',
            'Innovative platform designed to streamline operations and improve user experience.',
            'Next-generation application with cutting-edge technology and user-centric design.',
            'Robust system built for enterprise-level performance and reliability.',
            'Feature-rich platform that addresses complex business requirements efficiently.',
            'Modern solution leveraging latest technologies for optimal performance.',
            'Scalable architecture designed for high-availability and performance.',
            'User-friendly interface with powerful backend capabilities.',
            'Advanced analytics and reporting capabilities for data-driven decisions.',
            'Secure and compliant solution meeting industry standards.',
        ];

        return [
            'name' => fake()->randomElement($projectNames) . ' ' . fake()->numberBetween(1, 999),
            'description' => fake()->randomElement($descriptions),
            'user_id' => null, // Will be set in seeder
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'updated_at' => function (array $attributes) {
                return fake()->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }
}