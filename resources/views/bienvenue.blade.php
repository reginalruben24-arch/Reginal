@extends('layouts.app')
@section('title', 'Connecté')

@section('content')
    <div class="success">Bravo, vous êtes connecté !</div>
    <p>Bonjour {{ auth()->user()->prenom }} {{ auth()->user()->name }}.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>
@endsection