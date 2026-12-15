<x-layout.app>
    <x-slot name="title">Utilisateurs</x-slot>

    <main class="mx-auto w-full max-w-5xl px-6 py-10">
        <div class="mb-8 flex items-baseline justify-between gap-4">
            <h1 class="font-display text-2xl text-ivoire">Utilisateurs</h1>
            <p class="text-sm text-fumee">{{ $users->count() }} inscrit(s)</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($users as $user)
                <x-user-card :user="$user" />
            @empty
                <p class="text-fumee">Aucun utilisateur.</p>
            @endforelse
        </div>
    </main>
</x-layout.app>
