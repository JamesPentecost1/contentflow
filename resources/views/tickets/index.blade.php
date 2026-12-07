<x-layout title="Requests">
    <h1>Requests</h1>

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
                    <td colspan="5">No requests yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layout>
