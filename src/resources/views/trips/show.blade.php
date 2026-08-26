<x-layout>
    <a href="{{ route('trips.index') }}" class="mb-4 inline-block text-sm text-gray-500 hover:text-gray-900">
        &larr; Wróć do listy
    </a>

    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $trip->name }}</h1>
                <p class="text-gray-500">{{ $trip->destination }}</p>
            </div>
            <span class="shrink-0 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                {{ $trip->status }}
            </span>
        </div>

        <dl class="grid grid-cols-2 gap-4 border-t border-gray-100 pt-4 text-sm">
            <div>
                <dt class="text-gray-500">Od</dt>
                <dd class="font-medium text-gray-900">{{ $trip->start_date->format('d.m.Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Do</dt>
                <dd class="font-medium text-gray-900">{{ $trip->end_date->format('d.m.Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Budżet</dt>
                <dd class="font-medium text-gray-900">{{ $trip->budget ?? '—' }} zł</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-3 border-t border-gray-100 pt-4">
            <a href="{{ route('trips.edit', $trip) }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Edytuj
            </a>

            <form method="POST" action="{{ route('trips.destroy', $trip) }}"
                  onsubmit="return confirm('Na pewno usunąć ten wyjazd?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                    Usuń
                </button>
            </form>
        </div>
    </div>
</x-layout>
