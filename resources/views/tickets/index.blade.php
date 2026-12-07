<x-layout title="Requests">
    <h1>Requests</h1>

    {{-- Summary metrics, counted in the view (for now) --}}
    <div class="grid">
        <article>
            <small>Open</small>
            <h2>{{ $tickets->where('status', 'open')->count() }}</h2>
        </article>
        <article>
            <small>In progress</small>
            <h2>{{ $tickets->where('status', 'in_progress')->count() }}</h2>
        </article>
        <article>
            <small>Urgent, not done</small>
            <h2>{{ $tickets->where('priority', 'urgent')->where('status', '!=', 'done')->count() }}</h2>
        </article>
        <article>
            <small>Overdue</small>
            <h2>{{ $tickets->where('status', '!=', 'done')->filter(fn ($ticket) => $ticket->due_date?->lt(today()))->count() }}</h2>
        </article>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('tickets.index') }}">
        <fieldset role="group">
            <select name="status" aria-label="Status">
                <option value="">All statuses</option>
                @foreach (\App\Models\Ticket::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" aria-label="Priority">
                <option value="">All priorities</option>
                @foreach (\App\Models\Ticket::PRIORITIES as $value => $label)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit">Filter</button>
        </fieldset>
    </form>

    {{-- Filter condition, copy 1 --}}
    <p>
        Showing {{ $tickets->filter(fn ($ticket) => (! request('status') || $ticket->status === request('status')) && (! request('priority') || $ticket->priority === request('priority')))->count() }} requests
        · <a href="{{ route('tickets.index') }}">Clear filters</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Requester</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Due</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tickets as $ticket)
                {{-- Filter condition, copy 2 --}}
                @if ((! request('status') || $ticket->status === request('status')) && (! request('priority') || $ticket->priority === request('priority')))
                    <tr>
                        <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                        <td>{{ $ticket->requester }}</td>
                        <td>{{ $ticket->statusLabel() }}</td>
                        <td>{{ $ticket->priorityLabel() }}</td>
                        <td>{{ $ticket->due_date?->format('M j') ?? '—' }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- Filter condition, copy 3 --}}
    @if ($tickets->filter(fn ($ticket) => (! request('status') || $ticket->status === request('status')) && (! request('priority') || $ticket->priority === request('priority')))->isEmpty())
        <p>No requests match these filters.</p>
    @endif
</x-layout>
