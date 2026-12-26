<x-layout title="Edit request">
    <h1>Edit request</h1>

    <form method="POST" action="{{ route('tickets.update', $ticket) }}" novalidate>
        @csrf
        @method('PUT')
        @include('tickets._form')
        <button type="submit">Save changes</button>
    </form>
</x-layout>
