<x-layout.guest>

    <x-slot name="title">Connexion</x-slot>
    <div class="auth-page">

        <div class="auth-card">
            <div class="auth-body">
                <div class="auth-head">
                    <h1 class="auth-title">Connexion</h1>
                    <p class="auth-switch">
                        Pas encore inscrit ?
                        <a class="auth-link"
                           href="{{route('register')}}">
                            Inscrivez-vous ici
                        </a>
                    </p>
                </div>


                <!-- Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <p>Connectez-vous à votre compte</p>
                </form>
                <!-- End Form -->
            </div>
            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email">Adresse mail</label>
                    <input id="email" type="email" name="email" value="{{old('email')}}" required/>
                </div>

                <div class="form-group">
                    <div class="form-row">
                        <label for="password">Mot de passe</label>
                    </div>
                    <input id="password" type="password" name="password" required/>
                </div>

                <div class="form-check">
                    <input id="remember" name="remember" type="checkbox"/>
                    <label for="remember">Rester connecté</label>
                </div>

                <button type="submit" class="btn-primary">{{ __('Se connecter') }}</button>
            </form>
        </div>
    </div>
</x-layout.guest>
