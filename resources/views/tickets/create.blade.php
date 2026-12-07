<x-layout title="New request">
    <h1>New request</h1>

    <form method="POST" action="{{ route('tickets.store') }}" novalidate>
        @csrf
        @include('tickets._form')
        <button type="submit">Create request</button>
    </form>
</x-layout>
