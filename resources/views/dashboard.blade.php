@extends('layouts.portal_eventos')

@section('content')

<h1>Dashboard</h1>

<h2>Bem-vindo, {{ Auth::user()->name }}</h2>

@if(Auth::user()->isAdmin)

    <h3>Painel de Administração</h3>

    <p>Estás autenticado como Administrador.</p>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Eventos</h3>
            <p>Total: {{ $totalEvents }}</p>
            <p>Gestão de eventos do portal.</p>
            <a class="detail-button" href="{{ route('events.index') }}">Gerir Eventos</a>
        </div>

        <div class="dashboard-card">
            <h3>Categorias</h3>
            <p>Total: {{ $totalCategories }}</p>
            <p>Gestão de categorias.</p>
            <a class="detail-button" href="{{ route('categories.index') }}">Gerir Categorias</a>
        </div>

    </div>

@else

    <h3>Área do Cliente</h3>

    <p>Estás autenticado como Cliente.</p>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Eventos Disponíveis</h3>
            <p>Total: {{ $totalEvents }}</p>
            <p>Consulta os eventos do portal.</p>
            <a class="detail-button" href="{{ route('events.index') }}">Ver Eventos</a>
        </div>

        <div class="dashboard-card">
            <h3>Os Meus Bilhetes</h3>
            <p>Total: {{ $myTickets }}</p>
            <p>Consulta o teu histórico de bilhetes.</p>
            <a class="detail-button" href="{{ route('tickets.index') }}">Os Meus Bilhetes</a>
        </div>

    </div>

@endif

@endsection
