@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <h1>Connexion</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Se connecter</button>
    </form>

    <div class="link">
        Pas encore de compte ? <a href="{{ route('register') }}">Inscription</a>
    </div>
@endsection