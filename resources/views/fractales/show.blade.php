{{-- On réutilise le même layout que la liste (header + footer) --}}
<x-layout.app>
    <x-slot name="title">{{ $fractale->titre }}</x-slot>

    <div class="mx-auto my-12 flex w-full max-w-5xl flex-col gap-10 px-5">
        @if (session('status'))
            <p class="rounded-xl border border-or/40 bg-or/10 px-4 py-3 text-sm font-medium text-or">
                {{ session('status') }}
            </p>
        @endif

        <article class="grid gap-8 lg:grid-cols-2">
            {{-- Image display --}}
            <img src="{{ asset('storage/' . $fractale->chemin_thubnail) }}" alt="{{ $fractale->titre }}" class="w-full rounded-xl border object-cover">

            <div class="flex flex-col gap-5">
                <div>
                    <h1 class="text-3xl font-extrabold">{{ $fractale->titre }}</h1>
                    <p class="mt-2 text-sm text-fumee">par {{ $fractale->utilisateur->name }}</p>
                </div>

                {{-- Notes --}}
                <p class="w-fit rounded-full bg-or/15 px-3 py-1 text-sm font-semibold text-or">
                    @if ($fractale->avis_avg_valeur !== null)
                        {{ number_format($fractale->avis_avg_valeur, 2) }} / 5
                    @else
                        Pas encore noté
                    @endif
                </p>

                <p>{{ $fractale->description }}</p>

                <dl class="grid grid-cols-2 gap-4 rounded-xl border bg-cendre p-5 text-sm">
                    <div>
                        <dt class="text-fumee">Catégorie</dt>
                        <dd class="font-semibold">{{ $fractale->categorie }}</dd>
                    </div>
                    <div>
                        <dt class="text-fumee">Dimensions</dt>
                        <dd class="font-semibold">{{ $fractale->width }} × {{ $fractale->height }} px</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-fumee">Ligne de commande</dt>
                        <dd class="mt-1 overflow-x-auto rounded-lg bg-nuit p-3 font-mono text-xs">{{ $fractale->ligne_commande }}</dd>
                    </div>
                </dl>
            </div>
        </article>

        <section class="flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-xl font-semibold">Avis</h2>
                {{-- Review button --}}
                @can('create', [App\Models\Avis::class, $fractale])
                    <a href="{{ route('avis.create', $fractale) }}" class="rounded-full bg-braise px-5 py-2.5 font-semibold text-ivoire transition hover:bg-flamme hover:text-nuit active:scale-98">
                        Donner mon avis
                    </a>
                @endcan
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @forelse($fractale->avis->sortByDesc('created_at') as $avis)
                    <x-avis-card :avis="$avis" />
                @empty
                    <p class="text-fumee">Aucun avis pour le moment</p>
                @endforelse
            </div>


            @can('delete', $fractale)
                <form action="{{ route('fractales.destroy', $fractale) }}" method="POST"
                      onsubmit="return confirm('Supprimer cette fractale ? Ses avis seront supprimés aussi.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="cursor-pointer rounded-full bg-braise px-3.5 py-2 text-[0.9375rem] font-medium text-ivoire transition hover:bg-flamme hover:text-nuit active:scale-97">
                        Supprimer la fractale
                    </button>
                </form>
            @endcan
        </section>
    </div>
</x-layout.app>
