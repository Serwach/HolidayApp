<x-layout>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Wyjazdy</h1>
        <a href="{{ route('trips.create') }}"
           class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            Dodaj wyjazd
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($trips as $trip)
            <x-trip-card :trip="$trip" />
        @empty
            <p class="text-gray-500">Brak wyjazdów.</p>
        @endforelse
    </div>
</x-layout>
