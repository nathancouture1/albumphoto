@extends('app')
@section('content')
    <div class="forms">
        <form action="{{ route('register') }}" method="post">
            <h1><i class="fas fa-user-plus"></i> Créer un compte</h1>
            <div class="champ">
                <i class="fas fa-user"></i>
                <input type="text" name="name" required placeholder="Nom" value="{{ old('name') }}">
            </div>
            <div class="champ">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" required placeholder="Email" value="{{ old('email') }}">
            </div>
            <div class="champ">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="Mot de passe">
            </div>
            <div class="champ">
                <i class="fas fa-lock"></i>
                <input type="password" name="password_confirmation" required placeholder="Confirmer le mot de passe">
            </div>
            <input type="submit" value="Créer mon compte">
            <p class="bas">Déjà un compte ? <a href="{{ route('login') }}">Connectez-vous</a></p>
        </form>
    </div>
@endsection

