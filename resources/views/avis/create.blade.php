<x-layout.app>
    <x-slot name="title">Ajouter un avis</x-slot>

    {{-- Même style que les pages connexion / profil (classes auth-* dans app.css) --}}
    <div class="mx-auto my-16 w-full max-w-2xl px-5">
        <div class="auth-card">
            <div class="auth-body">
                <div class="auth-head">
                    <h1 class="auth-title">Ajouter un avis</h1>
                    <p class="auth-switch">Partagez votre avis sur « {{ $fractale->titre }} ».</p>
                </div>
            </div>

            <form method="POST" action="{{ route('avis.enregistrer', $fractale) }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="valeur">Note (0 à 5)</label>
                    <input type="number" name="valeur" id="valeur" value="{{ old('valeur') }}" min="0" max="5" step="0.01" required>
                    @error('valeur')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="avis">Avis</label>
                    <textarea name="avis" id="avis" required>{{ old('avis') }}</textarea>
                    @error('avis')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Envoyer mon avis</button>
            </form>
        </div>
    </div>
</x-layout.app>
