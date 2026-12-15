<x-layout.app>

    <x-slot name="title">Profil de {{ $user->name }}</x-slot>

    {{-- Formulaire à gauche, fractales postées à droite (empilés sur mobile).
         justify-center : si la section images n'est pas affichée, le formulaire reste centré. --}}
    <div class="mx-auto mt-16 flex w-full max-w-6xl flex-col items-start justify-center gap-8 px-5 lg:flex-row">
        <div class="auth-card w-full lg:w-[28rem] lg:shrink-0">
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
                    Modification du mot de passe :
                </p>

                <div class="form-group">
                    <label for="ancient">Ancien mot de passe</label>
                    <input id="ancient" type="password" name="ancient" autocomplete="current-password" />
                    @error('ancient')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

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



        {{-- Les images ne s'affichent que sur son propre profil, pas quand un admin modifie celui d'un autre --}}
        @if (auth()->id() === $user->id)

        <section class="w-full">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                <h2 class="font-display text-xl text-ivoire">Images postées</h2>
                <a href="{{ route('fractales.creer') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-braise px-5 py-2.5 font-semibold text-ivoire no-underline transition hover:bg-flamme hover:text-nuit active:scale-98">
                    Déposer une fractale
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @forelse ($fractales as $fractale)
                    <x-fractale-card :fractale="$fractale" />
                @empty
                    <p class="text-fumee">Aucune image postée.</p>
                @endforelse
            </div>
        </section>
        @endif
    </div>

    <script>
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');

        function verifier() {
            // Si rien n'est tapé dans les deux champs, on ne bloque pas le formulaire
            if (password.value === '' && confirmation.value === '') {
                confirmation.setCustomValidity('');
                return;
            }
            // Sinon, la confirmation doit être identique au nouveau mot de passe
            confirmation.setCustomValidity(
                confirmation.value === password.value ? '' : 'The passwords do not match.'
            );
        }
        password.addEventListener('input', verifier);
        confirmation.addEventListener('input', verifier);
    </script>



</x-layout.app>
