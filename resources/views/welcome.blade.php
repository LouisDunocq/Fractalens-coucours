<x-layout.app>
    <x-slot name="title">Welcome</x-slot>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <main class="flex flex-col gap-12 w-full max-w-[335px] py-10 lg:max-w-4xl">
            <div class="flex flex-col-reverse gap-6 lg:flex-row lg:items-center">
                <div class="lg:w-1/2">
                    <h1 class="text-2xl font-bold mb-4">Bienvenue au concours Fractalens</h1>
                    <p class="text-lg">Voici le site officiel du concours Fractalens.</p>
                </div>
                <div class="lg:w-1/2">
                    <img src="{{ Vite::asset('resources/images/fractalens-concours.png') }}" alt="App Screenshot" class="w-full h-auto">
                </div>
            </div>

            {{-- random list of fractale--}}
            <section>
                <h2 class="text-xl font-semibold mb-3">Quelques images de la compétition</h2>

                <div class="grid gap-4 sm:grid-cols-3">
                    @forelse ($fractales as $fractale)
                        <x-fractale-card :fractale="$fractale" />
                    @empty
                        <p>No image has been submitted yet.</p>
                    @endforelse
                </div>
            </section>

            {{-- Rules --}}
            <section>
                <h2 class="text-xl font-semibold mb-3">Règles de participation</h2>
                <ul class="list-disc pl-6 space-y-1">
                    <li>Vous devez disposer d’un compte pour soumettre une image ou pour attribuer une note.</li>
                    <li>Chaque image doit être une fractale et comporter un titre.</li>
                    <li>Les notes vont de 1 à 5 ; chaque personne ne peut attribuer qu’une seule note par image.</li>
                    <li>Vous ne pouvez pas noter vos propres images.</li>
                </ul>
            </section>
        </main>
    </div>
</x-layout.app>
