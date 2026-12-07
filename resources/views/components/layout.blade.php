@props(['title' => 'Requests'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · ContentFlow</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong><a href="{{ route('tickets.index') }}">ContentFlow</a></strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('tickets.index') }}">All requests</a></li>
                <li><a href="{{ route('tickets.create') }}" role="button">New request</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <article>{{ session('success') }}</article>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
