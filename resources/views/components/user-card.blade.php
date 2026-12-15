@props(['user'])

<article class="group flex flex-col gap-4 rounded-xl border bg-cendre p-5 transition hover:-translate-y-0.5 hover:border-braise/60">
    <div class="flex items-center gap-4">
        {{-- Pastille avec l'initiale : distingue les utilisateurs d'un coup d'œil --}}
        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-braise to-or font-display text-lg text-nuit" aria-hidden="true">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>

        <div class="min-w-0">
            <h3 class="truncate font-semibold text-ivoire">
                <a href="{{ route('users.edit', $user) }}" class="hover:text-or">{{ $user->name }}</a>
            </h3>
            @if ($user->is_admin)
                <span class="mt-1 inline-block rounded-full bg-or/15 px-2 py-0.5 text-xs font-medium text-or">Admin</span>
            @endif
        </div>
    </div>

    <dl class="flex justify-between text-sm text-fumee">
        <div>
            <dt class="sr-only">Fractales</dt>
            <dd><span class="font-semibold text-ivoire">{{ $user->fractales_count }}</span> fractale(s)</dd>
        </div>
        <div>
            <dt class="sr-only">Inscription</dt>
            <dd>depuis {{ $user->created_at?->format('d/m/Y') }}</dd>
        </div>
    </dl>

</article>
