@extends('layouts.portal_eventos')

@section('content')

<h1>Entrar</h1>

<div id="loginBox">

    <form id="loginForm"
          method="POST"
          action="{{ route('login') }}">

        @csrf

        <h3>Endereço de email</h3>

        <input
            id="email"
            name="email"
            type="email"
            placeholder="Endereço de Email"
            value="{{ old('email') }}"
            required
        >

        <h3>Senha</h3>

        <input
            id="password"
            name="password"
            type="password"
            placeholder="Senha"
            required
        >

        <div class="loginButtons">

            <a href="{{ url('/') }}">
                <div class="button">
                    Voltar
                </div>
            </a>

            <a href="{{ route('register') }}">
                <div class="button">
                    Registo
                </div>
            </a>

            <button type="submit" class="button">
                Entrar
            </button>

        </div>

    </form>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

</div>

@endsection
