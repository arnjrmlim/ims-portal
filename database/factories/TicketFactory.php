<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = date('Y');
        $seq = Ticket::count() + 1;
        $ticketNumber = sprintf('IT-%s-%06d', $year, $seq);

        return [
            'ticket_number' => $ticketNumber,
            'employee_name' => fake()->name(),
            'department' => fake()->randomElement(['IT', 'HR', 'Finance', 'Operations', 'Sales']),
            'contact' => fake()->email(),
            'computer_name' => fake()->word() . '-' . fake()->randomNumber(3),
            'category' => fake()->randomElement(['Hardware', 'Software', 'Network', 'Printer', 'Email', 'Account', 'Other']),
            'priority' => fake()->randomElement(['Low', 'Normal', 'High', 'Critical']),
            'description' => fake()->paragraph(),
            'screenshot_path' => null,
            'status' => fake()->randomElement(['Pending', 'In Progress', 'Waiting for User', 'Resolved', 'Closed', 'Cancelled']),
            'assigned_technician' => fake()->optional()->name(),
            'admin_notes' => fake()->optional()->paragraph(),
            'launch_params' => null,
            'resolved_at' => fake()->optional()->dateTime(),
        ];
    }
}
