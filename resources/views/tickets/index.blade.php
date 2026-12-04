@extends('layouts.portal_eventos')

@section('content')
<h1>Os Meus Bilhetes</h1>

@if(session('success'))
    <p class="alert-success" role="status">{{ session('success') }}</p>
@endif

<div class="tickets-list">
    @forelse($tickets as $ticket)
        <article class="ticket-card">
            <h2>{{ $ticket->event?->Name ?? 'Evento indisponível' }}</h2>
            <p><strong>Data do evento:</strong> {{ $ticket->event?->event_date?->format('d/m/Y H:i') ?? '—' }}</p>
            <p><strong>Local:</strong> {{ $ticket->event?->Location ?? '—' }}</p>
            <p><strong>Data da compra:</strong> {{ $ticket->date?->format('d/m/Y H:i') ?? '—' }}</p>
            <p><strong>Categoria:</strong> {{ $ticket->event?->category?->Name ?? '—' }}</p>
            <p><strong>Preço atual do bilhete:</strong>
                @if($ticket->event)
                    {{ number_format((float) $ticket->event->Cost, 2, ',', '.') }} €
                @else
                    —
                @endif
            </p>
            @if($ticket->event)
                <a class="detail-button" href="{{ route('events.show', $ticket->event) }}">Ver Evento</a>
            @endif
        </article>
    @empty
        <p>Ainda não compraste bilhetes.</p>
        <a class="detail-button" href="{{ route('events.index') }}">Explorar Eventos</a>
    @endforelse
</div>
<p class="field-hint">O preço mostrado é o preço atual do bilhete.</p>
@endsection
