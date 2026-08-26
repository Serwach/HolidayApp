<x-layout>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Dodaj wyjazd</h1>

    <form method="POST" action="{{ route('trips.store') }}" class="max-w-lg space-y-4">
        @csrf
        @include('trips._form', ['trip' => null])
    </form>
</x-layout>
