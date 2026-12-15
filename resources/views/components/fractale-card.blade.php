@props(['fractale'])
<a href="{{ route('fractales.show', $fractale) }}" class="block text-ivoire no-underline">
    <article class="overflow-hidden rounded-xl border bg-cendre transition hover:-translate-y-0.5 hover:border-braise/60">
        {{-- asset('storage/...') : l'image est dans storage/app/public, servie via public/storage --}}
        <img src="{{ asset('storage/' . $fractale->chemin_thubnail) }}" alt="{{ $fractale->titre }}" class="w-full h-48 object-cover">

        <div class="p-4">
            <h3 class="truncate font-semibold">{{ $fractale->titre }}</h3>
            <p class="text-sm text-fumee">par {{ $fractale->utilisateur->name }}</p>
            <p class="mt-2 text-sm font-semibold text-or">
                {{ $fractale->avis_avg_valeur !== null ? number_format($fractale->avis_avg_valeur, 1) . ' / 5' : 'Pas encore noté' }}
            </p>
        </div>
    </article>
</a>

