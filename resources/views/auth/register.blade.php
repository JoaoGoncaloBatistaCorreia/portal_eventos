
@extends('layouts.portal_eventos')

@section('content')

<h1>Registo</h1>

<div id="loginBox">

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <h3>Nome</h3>

        <input
            type="text"
            name="name"
            placeholder="Nome"
            value="{{ old('name') }}"
            required
        >

        <h3>Endereço de email</h3>

        <input
            type="email"
            name="email"
            placeholder="Endereço de Email"
            value="{{ old('email') }}"
            required
        >

        <h3>Senha</h3>

        <input
            type="password"
            name="password"
            placeholder="Senha"
            required
        >

        <h3>Confirmar Senha</h3>

        <input
            type="password"
            name="password_confirmation"
            placeholder="Confirmar Senha"
            required
        >

        <div class="loginButtons">

            <a href="{{ route('login') }}">
                Voltar
            </a>

            <button type="submit">
                Registar
            </button>

        </div>

    </form>

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

</div>

@endsection
