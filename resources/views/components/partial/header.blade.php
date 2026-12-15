<header class="main-header">
    <nav class="nav-links">
        <img src="{{ Vite::asset('resources/images/fractalens-concours.png') }}" alt="FractaLens" width="80" height="80">

        <h2>FractaLens</h2>

        <div class="nav-links">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Accueil</a>
            <a href="{{ route('fractales.index') }}"><i class="fa-solid fa-images"></i> Fractales</a>
            <a href="{{ route('classement') }}"><i class="fa-solid fa-trophy"></i> Classement</a>
            @guest
                <a href="{{ route('register') }}"><i class="fa-solid fa-user-pen"></i> S'inscrire</a>
                <a href="{{ route('login') }}"><i class="fa-solid fa-user"></i> Se connecter</a>
            @endguest
            @auth

                @can('admin')
                    <a href="{{ route('users.index') }}"><i class="fa-solid fa-users"></i> Utilisateurs</a>
                @endcan
                <a href="{{ route('users.edit', Auth::user()) }}"><i class="fa-solid fa-user"></i> {{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
                </form>
            @endauth
        </div>
    </nav>
</header>
