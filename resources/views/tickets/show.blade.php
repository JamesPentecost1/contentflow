<x-layout :title="$ticket->title">
    <hgroup>
        <h1>{{ $ticket->title }}</h1>
        <p>Requested by {{ $ticket->requester }} on {{ $ticket->created_at->format('M j, Y') }}</p>
    </hgroup>

    <table>
        <tbody>
            <tr>
                <th scope="row">Status</th>
                <td>{{ $ticket->statusLabel() }}</td>
            </tr>
            <tr>
                <th scope="row">Priority</th>
                <td>{{ $ticket->priorityLabel() }}</td>
            </tr>
            <tr>
                <th scope="row">Due</th>
                <td>{{ $ticket->due_date?->format('M j, Y') ?? 'No due date' }}</td>
            </tr>
            <tr>
                <th scope="row">Page</th>
                <td>
                    @if ($ticket->page_url)
                        <a href="{{ $ticket->page_url }}">{{ $ticket->page_url }}</a>
                    @else
                        —
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <p>{{ $ticket->description ?? 'No description.' }}</p>
</x-layout>
