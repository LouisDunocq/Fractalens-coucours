<x-layout.app>
    <x-slot name="title">Classement</x-slot>
    <main class="mx-auto w-full max-w-5xl px-6 py-10">
        <h1 class="mb-8 text-2xl font-bold">Classement</h1>
        <x-filtre-categorie :action="route('classement')" :categorie="$categorie" />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($fractals as $fractal)
                <div class="relative">
                    {{-- Le podium (3 premiers) en or, les autres en gris --}}
                    @if ($loop->iteration <= 3)
                        <p class="absolute left-3 top-3 z-1 rounded-full bg-or px-3 py-1 font-display text-sm text-nuit">
                    @else
                        <p class="absolute left-3 top-3 z-1 rounded-full bg-nuit/80 px-3 py-1 font-display text-sm text-ivoire">
                    @endif
                        @if ($loop->iteration === 1)
                            1<sup>er</sup>
                        @else
                            {{ $loop->iteration }}<sup>e</sup>
                        @endif
                    </p>
                    <x-fractale-card :fractale="$fractal" />
                </div>
            @empty
                <p class="text-fumee">Aucune fractale sur le site</p>
            @endforelse
        </div>
    </main>
</x-layout.app>
