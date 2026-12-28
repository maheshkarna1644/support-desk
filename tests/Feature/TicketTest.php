<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    private array $ticket = [
        'customer_name' => 'Asha Rao',
        'customer_email' => 'asha@example.com',
        'subject' => 'API returns 401',
        'description' => 'My key worked yesterday.',
        'priority' => 'high',
    ];

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
        $this->post('/tickets', $this->ticket)->assertRedirect('/login');

        $this->assertDatabaseEmpty('tickets');
    }

    public function test_the_list_shows_tickets(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get('/tickets')
            ->assertOk()
            ->assertSee($ticket->subject);
    }

    public function test_the_list_is_split_into_pages(): void
    {
        Ticket::factory(11)->create();

        $this->actingAs(User::factory()->create())
            ->get('/tickets?page=2')
            ->assertOk()
            ->assertSee('Page 2 of 2')
            ->assertViewHas('tickets', fn ($tickets) => $tickets->count() === 1);
    }

    public function test_a_user_can_create_a_ticket(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/tickets/create')->assertOk();
        $this->post('/tickets', $this->ticket)->assertRedirect('/tickets/1');
        $this->get('/tickets/1')->assertOk()->assertSee('API returns 401');

        $this->assertSame(TicketStatus::Open, Ticket::first()->status);
    }

    public function test_bad_ticket_details_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/tickets', [...$this->ticket, 'customer_email' => 'nope', 'priority' => 'urgent'])
            ->assertSessionHasErrors(['customer_email', 'priority']);

        $this->assertDatabaseEmpty('tickets');
    }
}
