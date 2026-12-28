@extends('layouts.app')

@section('title', 'New ticket')

@section('content')
    <h1>New ticket</h1>
    <form class="card" method="POST" action="{{ route('tickets.store') }}">
        @csrf
        <label for="customer_name">Customer name</label>
        <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="255">
        @error('customer_name') <p class="error">{{ $message }}</p> @enderror

        <label for="customer_email">Customer email</label>
        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" required maxlength="255">
        @error('customer_email') <p class="error">{{ $message }}</p> @enderror

        <label for="subject">Subject</label>
        <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="255">
        @error('subject') <p class="error">{{ $message }}</p> @enderror

        <label for="description">What happened?</label>
        <textarea id="description" name="description" rows="6" required maxlength="5000">{{ old('description') }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            @foreach ($priorities as $priority)
                <option value="{{ $priority->value }}" @selected(old('priority', 'normal') === $priority->value)>{{ ucfirst($priority->value) }}</option>
            @endforeach
        </select>
        @error('priority') <p class="error">{{ $message }}</p> @enderror

        <button>Create ticket</button>
    </form>
@endsection
