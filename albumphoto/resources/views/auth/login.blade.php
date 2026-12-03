@extends('app')
@section('content')
    <div class="forms">
        <form action="{{route("login")}}" method="post">
            <h1><i class="fas fa-right-to-bracket"></i>Se connecter</h1>
            <div class="champ">
                <i class="fas fa-envelope"></i>
                 <input type="email" name="email" required placeholder="Email" /><br />
            </div>

            <div class="champ">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="Password" /><br />
            </div>
            
            <div class="champ">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="Password" /><br />
            </div>
            <p class="bas">Remember me<input type="checkbox" name="remember"/><br /></p>
            <input type="submit" /><br />
        </form>
    </div>
@endsection

