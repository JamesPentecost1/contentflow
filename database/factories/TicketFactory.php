<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        $task = fake()->randomElement(['Update copy', 'Fix broken links', 'Replace hero image', 'Add FAQ section', 'Compress images', 'Fix mobile layout']);
        $page = fake()->randomElement(['Home', 'Pricing', 'About', 'Blog', 'Careers', 'Support']);

        return [
            'title' => "{$task} on the {$page} page",
            'description' => fake()->paragraph(),
            'requester' => fake()->name(),
            'page_url' => 'https://example.com/'.strtolower($page),
            'status' => fake()->randomElement(array_keys(Ticket::STATUSES)),
            'priority' => fake()->randomElement(array_keys(Ticket::PRIORITIES)),
            'due_date' => fake()->optional(0.7)->dateTimeBetween('-1 week', '+3 weeks'),
        ];
    }
}