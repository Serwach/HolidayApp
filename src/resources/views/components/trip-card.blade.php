@props(['trip'])

<a href="{{ route('trips.show', $trip) }}"
   class="block rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $trip->name }}</h2>
            <p class="text-sm text-gray-500">{{ $trip->destination }}</p>
        </div>
        <span class="shrink-0 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
            {{ $trip->status }}
        </span>
    </div>

    <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
        <span>{{ $trip->start_date->format('d.m.Y') }} – {{ $trip->end_date->format('d.m.Y') }}</span>
        @if ($trip->budget)
            <span class="font-medium text-gray-900">{{ $trip->budget }} zł</span>
        @endif
    </div>
</a>
