@props(['avis'])

<article class="flex flex-col gap-4 rounded-xl border bg-cendre p-5">
    <div class="flex items-center gap-4">
        {{-- Pastille avec l'initiale de l'auteur de l'avis --}}
        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-braise to-or font-display text-lg text-nuit" aria-hidden="true">
            {{ mb_strtoupper(mb_substr($avis->user->name, 0, 1)) }}
        </div>

        <div class="min-w-0">
            <h3 class="truncate font-semibold text-ivoire">{{ $avis->user->name }}</h3>
            <p class="text-sm text-or">{{ $avis->valeur }} / 5</p>
        </div>
    </div>

    <p class="break-words text-ivoire">{{ $avis->avis }}</p>

    <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-2">
        <p class="text-sm text-fumee">le {{ $avis->created_at?->format('d/m/Y') }}</p>

        @if (auth()->user()?->can('update', $avis) || auth()->user()?->can('delete', $avis))
            <div class="flex items-center gap-3 text-sm font-medium">
                @can('update', $avis)
                    <a href="{{ route('avis.edit', $avis) }}" class="text-or transition hover:underline">
                        Modifier
                    </a>
                @endcan

                @can('delete', $avis)
                    <form action="{{ route('avis.destroy', $avis) }}" method="POST" onsubmit="return confirm('Supprimer cet avis ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cursor-pointer text-braise transition hover:underline">
                            Supprimer
                        </button>
                    </form>
                @endcan
            </div>
        @endif
    </div>
</article>
