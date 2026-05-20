<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Quizzes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($categories as $category)
                    @php $theme = \App\Support\SportCategoryThemes::for($category); @endphp

                    <a href="{{ route('quiz.show', $category) }}"
                       class="group flex flex-col rounded-lg border border-gray-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:ring-2 {{ $theme['card'] }}">
                        <div class="flex flex-col flex-grow p-6">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-lg text-2xl ring-1 {{ $theme['badge'] }}">
                                    <i class="{{ $theme['icon'] }}" aria-hidden="true"></i>
                                </span>
                                <h3 class="text-lg font-semibold text-gray-900 transition-colors {{ $theme['title'] }}">
                                    {{ $category->name }}
                                </h3>
                            </div>
                            <p class="text-sm text-gray-500 leading-relaxed flex-grow">
                                {{ $category->description ?: 'No description provided.' }}
                            </p>
                            <div class="mt-4 flex items-center justify-between text-xs">
                                <span class="text-gray-400">
                                    {{ $category->questions_count }} {{ __('questions') }}
                                </span>
                                <span class="font-medium group-hover:translate-x-1 transition-transform inline-flex items-center gap-1 {{ $theme['accent'] }}">
                                    {{ __('Start') }}
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-lg border border-gray-200 bg-white shadow-sm">
                        <div class="p-12 text-center text-gray-500">
                            <p class="text-lg font-medium">{{ __('No quiz categories available yet.') }}</p>
                            <p class="text-sm mt-2">
                                {{ __('Run') }}
                                <code class="text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded text-xs">php artisan db:seed</code>
                                {{ __('to populate the database.') }}
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
