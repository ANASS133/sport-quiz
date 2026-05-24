@props(['category' => null])

@php
    $availableIcons = [
        'fa-solid fa-futbol'           => 'Football',
        'fa-solid fa-basketball'       => 'Basketball',
        'fa-solid fa-table-tennis'     => 'Tennis',
        'fa-solid fa-flag-checkered'   => 'Formula 1',
        'fa-solid fa-medal'            => 'Olympics',
        'fa-solid fa-baseball'         => 'Cricket / Baseball',
        'fa-solid fa-hand-fist'        => 'Boxing',
        'fa-solid fa-football'         => 'Rugby',
        'fa-solid fa-volleyball'       => 'Volleyball',
        'fa-solid fa-hockey-puck'      => 'Hockey',
        'fa-solid fa-golf-ball-tee'    => 'Golf',
        'fa-solid fa-person-swimming'  => 'Swimming',
        'fa-solid fa-person-running'   => 'Running',
        'fa-solid fa-person-biking'    => 'Cycling',
        'fa-solid fa-trophy'           => 'Trophy',
    ];

    $availableColors = \App\Support\SportCategoryThemes::ALLOWED_COLORS;

    $selectedIcon  = old('icon', $category?->icon);
    $selectedColor = old('color', $category?->color);
@endphp

<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" id="name" required
               value="{{ old('name', $category?->name) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-gray-700">Slug <span class="text-gray-400">(optional, auto-generated from name)</span></label>
        <input type="text" name="slug" id="slug"
               value="{{ old('slug', $category?->slug) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $category?->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <p class="block text-sm font-medium text-gray-700 mb-2">Icon</p>
            <div class="flex flex-wrap gap-1.5">
                @foreach ($availableIcons as $iconClass => $label)
                    <label class="cursor-pointer" title="{{ $label }}">
                        <input type="radio" name="icon" value="{{ $iconClass }}"
                               @checked($selectedIcon === $iconClass)
                               class="peer sr-only" />
                        <div class="flex h-9 w-9 items-center justify-center rounded-md border border-gray-200 transition hover:border-indigo-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:ring-1 peer-checked:ring-indigo-600">
                            <i class="{{ $iconClass }} text-sm text-gray-700"></i>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('icon') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <p class="block text-sm font-medium text-gray-700 mb-2">Color</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($availableColors as $colorName)
                    <label class="cursor-pointer" title="{{ ucfirst($colorName) }}">
                        <input type="radio" name="color" value="{{ $colorName }}"
                               @checked($selectedColor === $colorName)
                               class="peer sr-only" />
                        <div class="h-6 w-6 rounded-full ring-2 ring-transparent ring-offset-1 transition peer-checked:ring-gray-800 bg-{{ $colorName }}-500"></div>
                    </label>
                @endforeach
            </div>
            @error('color') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
