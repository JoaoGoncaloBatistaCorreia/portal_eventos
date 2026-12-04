@extends('layouts.portal_eventos')

@section('content')

<div class="section-heading">
    <p class="eyebrow">Conhece o evento</p>
    <h1>Detalhes do Evento</h1>
</div>
<div class="event-details">
    <div class="event-details-media">
        @if($event->img)
            <img src="{{ asset($event->img) }}" alt="{{ $event->Name }}" class="event-image">
        @else
            <div class="event-placeholder">Imagem não disponível</div>
        @endif
    </div>
    <div class="event-details-copy">
        <h2>{{ $event->Name }}</h2>
        <h3>Descrição</h3>
        <p>{{ $event->Description }}</p>
        <p><strong>Data:</strong> {{ $event->event_date?->format('d/m/Y H:i') }}</p>
        <p><strong>Local:</strong> {{ $event->Location }}</p>
        <h3>Categoria</h3>
        <p><a href="{{ route('categories.events', $event->category_id) }}">{{ $event->category?->Name ?? 'Sem categoria' }}</a></p>
        <h3>Preço do bilhete</h3>
        <p class="event-price">{{ number_format((float) $event->Cost, 2, ',', '.') }} €</p>
        @if(session('success'))
            <p class="alert-success" role="status">{{ session('success') }}</p>
        @endif
        <div class="event-actions">
            @auth
                @if(auth()->user()->isAdmin)
                    <a class="detail-button" href="{{ route('events.edit', $event) }}">Editar Evento</a>
                @else
                    <form method="POST" action="{{ route('tickets.store', $event) }}"
                          onsubmit="return confirm('Confirmar a compra do bilhete para este evento?');">
                        @csrf
                        <button type="submit" class="detail-button">Comprar Bilhete</button>
                    </form>
                @endif
            @else
                <a class="detail-button" href="{{ route('login') }}">Inicia sessão para comprar um bilhete.</a>
            @endauth
            <a href="{{ route('events.index') }}" class="detail-button button-secondary">Voltar aos Eventos</a>
        </div>
    </div>
</div>

@endsection
