<?php

use App\Models\Ticket;

function validTicket(array $overrides = []): array
{
    return array_merge([
        'title' => 'Update pricing page copy',
        'description' => 'New prices go live on Monday.',
        'requester' => 'Dana from Marketing',
        'page_url' => 'https://example.com/pricing',
        'status' => 'open',
        'priority' => 'high',
        'due_date' => now()->addWeek()->toDateString(),
    ], $overrides);
}

it('lists requests on the index page', function () {
    Ticket::factory()->create(['title' => 'Fix the footer links']);

    $this->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Fix the footer links');
});

it('shows a single request', function () {
    $ticket = Ticket::factory()->create();

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee($ticket->title);
});

it('creates a request', function () {
    $response = $this->post(route('tickets.store'), validTicket());

    $ticket = Ticket::first();
    $response->assertRedirect(route('tickets.show', $ticket));
    expect($ticket->title)->toBe('Update pricing page copy');
});

it('updates a request', function () {
    $ticket = Ticket::factory()->create(['status' => 'open']);

    $this->put(route('tickets.update', $ticket), validTicket(['status' => 'done']))
        ->assertRedirect(route('tickets.show', $ticket));

    expect($ticket->fresh()->status)->toBe('done');
});

it('deletes a request', function () {
    $ticket = Ticket::factory()->create();

    $this->delete(route('tickets.destroy', $ticket))
        ->assertRedirect(route('tickets.index'));

    $this->assertModelMissing($ticket);
});

it('requires a title and a requester', function () {
    $this->post(route('tickets.store'), validTicket(['title' => '', 'requester' => '']))
        ->assertSessionHasErrors(['title', 'requester']);

    $this->assertDatabaseCount('tickets', 0);
});

it('rejects an unknown status or priority', function () {
    $this->post(route('tickets.store'), validTicket(['status' => 'someday', 'priority' => 'whenever']))
        ->assertSessionHasErrors(['status', 'priority']);
});

it('rejects a past due date on new requests', function () {
    $this->post(route('tickets.store'), validTicket(['due_date' => now()->subDay()->toDateString()]))
        ->assertSessionHasErrors('due_date');
});

it('filters requests by status and priority', function () {
    Ticket::factory()->create(['title' => 'Urgent open request', 'status' => 'open', 'priority' => 'urgent']);
    Ticket::factory()->create(['title' => 'Finished low request', 'status' => 'done', 'priority' => 'low']);

    $this->get(route('tickets.index', ['status' => 'open', 'priority' => 'urgent']))
        ->assertSee('Urgent open request')
        ->assertDontSee('Finished low request');
});

it('finds matching requests beyond the first page', function () {
    Ticket::factory()->create([
        'title' => 'Old urgent request',
        'priority' => 'urgent',
        'created_at' => now()->subWeek(),
    ]);
    Ticket::factory(12)->create(['priority' => 'low']);

    $this->get(route('tickets.index', ['priority' => 'urgent']))
        ->assertSee('Old urgent request');
});
