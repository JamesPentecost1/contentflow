<x-layout title="Requests">
    <h1>Requests</h1>

    <div class="grid">
        <article>
            <small>Open</small>
            <h2>{{ $summary['open'] }}</h2>
        </article>
        <article>
            <small>In progress</small>
            <h2>{{ $summary['in_progress'] }}</h2>
        </article>
        <article>
            <small>Urgent, not done</small>
            <h2>{{ $summary['urgent'] }}</h2>
        </article>
        <article>
            <small>Overdue</small>
            <h2>{{ $summary['overdue'] }}</h2>
        </article>
    </div>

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

    <p>
        Showing {{ $tickets->total() }} requests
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
            @forelse ($tickets as $ticket)
                <tr>
                    <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                    <td>{{ $ticket->requester }}</td>
                    <td>{{ $ticket->statusLabel() }}</td>
                    <td>{{ $ticket->priorityLabel() }}</td>
                    <td>{{ $ticket->due_date?->format('M j') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No requests match these filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav>
        <ul>
            <li>Page {{ $tickets->currentPage() }} of {{ $tickets->lastPage() }}</li>
        </ul>
        <ul>
            @if ($tickets->previousPageUrl())
                <li><a href="{{ $tickets->previousPageUrl() }}">Previous</a></li>
            @endif
            @if ($tickets->nextPageUrl())
                <li><a href="{{ $tickets->nextPageUrl() }}">Next</a></li>
            @endif
        </ul>
    </nav>
</x-layout>
