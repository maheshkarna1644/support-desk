@extends('layouts.app')

@section('title', 'Tickets')

@section('content')
    <div class="row">
        <h1>Tickets</h1>
        <a class="button" href="{{ route('tickets.create') }}">New ticket</a>
    </div>

    <div class="card scroll">
        <table>
            <thead>
                <tr><th>#</th><th>Subject</th><th>Customer</th><th>Priority</th><th>Status</th><th>Created</th></tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->id }}</td>
                        <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->subject }}</a></td>
                        <td>{{ $ticket->customer_name }}</td>
                        <td>{{ ucfirst($ticket->priority->value) }}</td>
                        <td><span class="badge {{ $ticket->status->value }}">{{ ucfirst($ticket->status->value) }}</span></td>
                        <td>{{ $ticket->created_at->format('j M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No tickets yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($tickets->hasPages())
        <nav class="pagination" aria-label="Ticket pages">
            @if ($tickets->previousPageUrl())
                <a href="{{ $tickets->previousPageUrl() }}">Previous</a>
            @endif
            <span>Page {{ $tickets->currentPage() }} of {{ $tickets->lastPage() }}</span>
            @if ($tickets->nextPageUrl())
                <a href="{{ $tickets->nextPageUrl() }}">Next</a>
            @endif
        </nav>
    @endif
@endsection
