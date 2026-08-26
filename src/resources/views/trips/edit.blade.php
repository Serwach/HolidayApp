<x-layout>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Edytuj wyjazd</h1>

    <form method="POST" action="{{ route('trips.update', $trip) }}" class="max-w-lg space-y-4">
        @csrf
        @method('PUT')
        @include('trips._form', ['trip' => $trip])
    </form>
</x-layout>
