{{-- Wspólne pola formularza dla create.blade.php i edit.blade.php.
     $trip jest null przy tworzeniu (puste pola) albo istniejącym modelem przy edycji
     (pola wypełnione jego wartościami) — old() ma zawsze priorytet (błąd walidacji). --}}

<div>
    <label class="block text-sm font-medium text-gray-700">Nazwa</label>
    <input type="text" name="name" value="{{ old('name', $trip->name ?? '') }}"
           class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Miejsce docelowe</label>
    <input type="text" name="destination" value="{{ old('destination', $trip->destination ?? '') }}"
           class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    @error('destination') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Data od</label>
        <input type="date" name="start_date" value="{{ old('start_date', $trip?->start_date?->format('Y-m-d')) }}"
               class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
        @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Data do</label>
        <input type="date" name="end_date" value="{{ old('end_date', $trip?->end_date?->format('Y-m-d')) }}"
               class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
        @error('end_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Budżet (zł)</label>
    <input type="number" step="0.01" name="budget" value="{{ old('budget', $trip->budget ?? '') }}"
           class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
    @error('budget') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Status</label>
    <select name="status" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
        @foreach (['planning' => 'Planowanie', 'in_progress' => 'W trakcie', 'completed' => 'Zakończony'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $trip->status ?? 'planning') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<button type="submit"
        class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
    Zapisz
</button>
