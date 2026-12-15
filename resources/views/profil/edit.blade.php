<x-layout.app>

    <x-slot name="title">Modifier mon profil</x-slot>

    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-body">
                <div class="auth-head">
                    <h1 class="auth-title">Profil de {{ $user->name }}</h1>
                    <p class="auth-switch">Modifiez vos informations personnelles ou votre mot de passe.</p>
                </div>

                @if (session('status'))
                    <div class="rounded-xl border border-or/40 bg-or/10 px-4 py-3 text-sm font-medium text-or">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('users.update', $user) }}" class="auth-form">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="name">Nom</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus />
                    @error('name')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Adresse mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required />
                    @error('email')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <hr>
                <p class="text-sm">
                    Laissez ces champs vides pour conserver votre mot de passe actuel :
                </p>

                <div class="form-group">
                    <label for="password">Nouveau mot de passe</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" />
                    @error('password')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" />
                </div>

                <button type="submit" class="btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </div>

    <script>
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');

        function verifier() {
            if (password.value === '' && confirmation.value === '') {
                confirmation.setCustomValidity('');
                return;
            }
            confirmation.setCustomValidity(
                confirmation.value === password.value ? '' : 'Les mots de passe ne correspondent pas.'
            );
        }
        password.addEventListener('input', verifier);
        confirmation.addEventListener('input', verifier);
    </script>

</x-layout.app>
