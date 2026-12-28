@extends('layouts.app')

@section('title', 'Ticket #'.$ticket->id)

@section('content')
    <p><a href="{{ route('tickets.index') }}">Back to tickets</a></p>
    <div class="row">
        <h1>{{ $ticket->subject }}</h1>
        <span class="badge {{ $ticket->status->value }}">{{ ucfirst($ticket->status->value) }}</span>
    </div>
    <div class="card">
        <p><strong>Customer:</strong> {{ $ticket->customer_name }} ({{ $ticket->customer_email }})</p>
        <p><strong>Priority:</strong> {{ ucfirst($ticket->priority->value) }}</p>
        <p><strong>Created:</strong> {{ $ticket->created_at->format('j M Y, H:i') }}</p>
        <p class="description">{{ $ticket->description }}</p>
    </div>
@endsection
