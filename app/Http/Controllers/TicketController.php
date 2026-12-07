<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $priority = $request->query('priority');

        $tickets = Ticket::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($priority, fn ($query) => $query->where('priority', $priority))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'open' => Ticket::where('status', 'open')->count(),
            'in_progress' => Ticket::where('status', 'in_progress')->count(),
            'urgent' => Ticket::where('priority', 'urgent')->where('status', '!=', 'done')->count(),
            'overdue' => Ticket::where('status', '!=', 'done')->whereDate('due_date', '<', today())->count(),
        ];

        return view('tickets.index', [
            'tickets' => $tickets,
            'summary' => $summary,
        ]);
    }

    public function create()
    {
        return view('tickets.create', ['ticket' => new Ticket]);
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = Ticket::create($request->validated());

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Request created.');
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', ['ticket' => $ticket]);
    }

    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', ['ticket' => $ticket]);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $ticket->update($request->validated());

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Request updated.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Request deleted.');
    }
}
