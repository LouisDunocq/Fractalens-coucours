<x-layout.app>
    <x-slot name="title">Déposer une fractale</x-slot>

    {{-- Même style que les pages connexion / profil (classes auth-* dans app.css) --}}
    <div class="mx-auto my-16 w-full max-w-2xl px-5">
        <div class="auth-card">
            <div class="auth-body">
                <div class="auth-head">
                    <h1 class="auth-title">Déposer une fractale</h1>
                    <p class="auth-switch">Partagez votre création avec la ligne de commande FractaLens qui l'a générée.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('fractales.enregistrer') }}" enctype="multipart/form-data" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="titre">Titre</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre') }}" maxlength="150" required>
                    @error('titre')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <select name="categorie" id="categorie" required>
                        <option value="">Choisir une catégorie</option>
                        <option value="Julia" @selected(old('categorie') === 'Julia')>Julia</option>
                        <option value="Mandelbrot" @selected(old('categorie') === 'Mandelbrot')>Mandelbrot</option>
                        <option value="Libre" @selected(old('categorie') === 'Libre')>Libre</option>
                    </select>
                    @error('categorie')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="ligne_commande">Ligne de commande FractaLens</label>
                    <textarea name="ligne_commande" id="ligne_commande" class="font-mono text-sm" required>{{ old('ligne_commande') }}</textarea>
                    @error('ligne_commande')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Hauteur et largeur côte à côte --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="width">Largeur (px)</label>
                        <input type="number" name="width" id="width" value="{{ old('width') }}" min="1" required>
                        @error('width')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="height">Hauteur (px)</label>
                        <input type="number" name="height" id="height" value="{{ old('height') }}" min="1" required>
                        @error('height')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="thumbnail">Image miniature</label>
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*" required>
                    <p class="form-hint">5 Mo maximum.</p>
                    @error('thumbnail')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image_grande">Image grand format</label>
                    <input type="file" name="image_grande" id="image_grande" accept="image/*" required>
                    <p class="form-hint">10 Mo maximum.</p>
                    @error('image_grande')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Soumettre ma fractale</button>
            </form>
        </div>
    </div>
</x-layout.app>
