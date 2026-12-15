@props([
    'action',
    'categorie' => null,
])
<form method="GET" action="{{ $action }}"
      class="mb-6 flex flex-wrap items-center gap-3">
    <label for="categorie" class="text-sm font-medium text-fumee">
        Filtrer par catégorie :
    </label>
    <select
        name="categorie"
        id="categorie"
        class="cursor-pointer rounded-full border bg-cendre px-4 py-2 text-sm text-ivoire transition hover:border-or/50 focus:border-or focus:outline-none"
        onchange="this.form.submit()">
        <option value="">Toutes les catégories</option>
        @foreach (['Julia', 'Mandelbrot', 'Libre'] as $cat)
            <option value="{{ $cat }}" @selected($categorie === $cat)>
                {{ $cat }}
            </option>
        @endforeach
    </select>
</form>
