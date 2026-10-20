<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * @group integration
 * @requires MySQL test database configured
 */
class TicketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('tickets');
    }

    public function test_authenticated_user_can_view_tickets_list()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($user)
            ->get('/tickets');

        $response->assertStatus(200);
        $response->assertSee($ticket->ticket_number);
    }

    public function test_authenticated_user_can_create_ticket()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/tickets', [
                'employee_name' => 'John Doe',
                'department' => 'IT',
                'contact' => 'john@example.com',
                'computer_name' => 'PC001',
                'category' => 'Hardware',
                'priority' => 'Normal',
                'description' => 'Test ticket description',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'employee_name' => 'John Doe',
            'department' => 'IT',
        ]);
    }

    public function test_ticket_creation_logs_activity()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/tickets', [
                'employee_name' => 'John Doe',
                'department' => 'IT',
                'contact' => 'john@example.com',
                'computer_name' => 'PC001',
                'category' => 'Hardware',
                'priority' => 'Normal',
                'description' => 'Test ticket description',
            ]);

        $this->assertDatabaseHas('ticket_logs', [
            'action' => 'created',
        ]);
    }

    public function test_authenticated_user_can_view_ticket_details()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($user)
            ->get("/tickets/{$ticket->id}");

        $response->assertStatus(200);
        $response->assertSee($ticket->ticket_number);
        $response->assertSee($ticket->employee_name);
    }

    public function test_authenticated_user_can_update_ticket_status()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['status' => 'Pending']);

        $response = $this->actingAs($user)
            ->put("/tickets/{$ticket->id}", [
                'status' => 'In Progress',
                'assigned_technician' => 'Tech One',
                'admin_notes' => 'Working on it',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'In Progress',
            'assigned_technician' => 'Tech One',
        ]);
    }

    public function test_status_change_logs_activity()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['status' => 'Pending']);

        $this->actingAs($user)
            ->put("/tickets/{$ticket->id}", [
                'status' => 'In Progress',
                'assigned_technician' => 'Tech One',
            ]);

        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'action' => 'status_changed',
            'old_status' => 'Pending',
            'new_status' => 'In Progress',
        ]);
    }

    public function test_authenticated_user_can_delete_ticket()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($user)
            ->delete("/tickets/{$ticket->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('tickets', [
            'id' => $ticket->id,
        ]);
    }

    public function test_ticket_search_filters_by_employee_name()
    {
        $user = User::factory()->create();
        $ticket1 = Ticket::factory()->create(['employee_name' => 'John Doe']);
        $ticket2 = Ticket::factory()->create(['employee_name' => 'Jane Smith']);

        $response = $this->actingAs($user)
            ->get('/tickets?search=John');

        $response->assertStatus(200);
        $response->assertSee($ticket1->ticket_number);
        $response->assertDontSee($ticket2->ticket_number);
    }

    public function test_ticket_filters_by_status()
    {
        $user = User::factory()->create();
        $ticket1 = Ticket::factory()->create(['status' => 'Pending']);
        $ticket2 = Ticket::factory()->create(['status' => 'Resolved']);

        $response = $this->actingAs($user)
            ->get('/tickets?status=Pending');

        $response->assertStatus(200);
        $response->assertSee($ticket1->ticket_number);
        $response->assertDontSee($ticket2->ticket_number);
    }

    public function test_unauthenticated_user_cannot_create_ticket()
    {
        $response = $this->post('/tickets', [
            'employee_name' => 'John Doe',
            'department' => 'IT',
            'computer_name' => 'PC001',
            'category' => 'Hardware',
            'priority' => 'Normal',
            'description' => 'Test ticket description',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_update_ticket()
    {
        $ticket = Ticket::factory()->create();

        $response = $this->put("/tickets/{$ticket->id}", [
            'status' => 'In Progress',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_delete_ticket()
    {
        $ticket = Ticket::factory()->create();

        $response = $this->delete("/tickets/{$ticket->id}");

        $response->assertRedirect('/login');
    }
}
