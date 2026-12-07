<label>
    Title
    <input type="text" name="title" value="{{ old('title', $ticket->title) }}" @error('title') aria-invalid="true" @enderror>
    @error('title') <small>{{ $message }}</small> @enderror
</label>

<label>
    Requester
    <input type="text" name="requester" value="{{ old('requester', $ticket->requester) }}" @error('requester') aria-invalid="true" @enderror>
    @error('requester') <small>{{ $message }}</small> @enderror
</label>

<label>
    Page URL (optional)
    <input type="url" name="page_url" value="{{ old('page_url', $ticket->page_url) }}" placeholder="https://example.com/pricing" @error('page_url') aria-invalid="true" @enderror>
    @error('page_url') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>
        Status
        <select name="status" @error('status') aria-invalid="true" @enderror>
            @foreach (\App\Models\Ticket::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $ticket->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <small>{{ $message }}</small> @enderror
    </label>

    <label>
        Priority
        <select name="priority" @error('priority') aria-invalid="true" @enderror>
            @foreach (\App\Models\Ticket::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $ticket->priority) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('priority') <small>{{ $message }}</small> @enderror
    </label>

    <label>
        Due date (optional)
        <input type="date" name="due_date" value="{{ old('due_date', $ticket->due_date?->format('Y-m-d')) }}" @error('due_date') aria-invalid="true" @enderror>
        @error('due_date') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>
    Description (optional)
    <textarea name="description" rows="5">{{ old('description', $ticket->description) }}</textarea>
    @error('description') <small>{{ $message }}</small> @enderror
</label>
