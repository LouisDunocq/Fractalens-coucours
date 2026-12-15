<x-layout.guest>

    <x-slot name="title">Inscription</x-slot>
    <div class="auth-page">

        <div class="auth-card">
            <div class="auth-body">
                <div class="auth-head">
                    <h1 class="auth-title">Inscription</h1>
                    <p class="auth-switch">
                        Déjà inscrit ?
                        <a class="auth-link"
                           href="{{route('login')}}">
                            connectez-vous ici
                        </a>
                    </p>
                </div>


                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="auth-form">

                </form>
                <!-- End Form -->
                </div>
            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="name">Nom</label>
                    <input id="name" type="text" name="name" :value={{old('name')}} required autofocus />
                    @error('name')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Adresse mail</label>
                    <input id="email" type="email" name="email" :value={{old('email')}} required />
                    @error('email')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" />
                    @error('password')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <button type="submit" class="btn-primary">S'inscrire</button>
            </form>
        </div>
    </div>
    <script>
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');

        function verifier() {
            confirmation.setCustomValidity(
                confirmation.value === password.value ? '' : 'Les mots de passe ne correspondent pas.'
            );
        }

        password.addEventListener('input', verifier);
        confirmation.addEventListener('input', verifier);
    </script>
</x-layout.guest>
