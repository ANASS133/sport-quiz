<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Settings'],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            @if (session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" class="rounded-lg border border-gray-200 bg-white shadow-sm">
                @csrf
                @method('PATCH')

                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Site Configuration</h2>
                </div>

                <div class="space-y-6 p-6">
                    <div>
                        <label for="site_name" class="block text-sm font-medium text-gray-700">Site Name</label>
                        <input id="site_name" name="site_name" type="text" required
                               value="{{ old('site_name', $settings['site_name']) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('site_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="site_description" class="block text-sm font-medium text-gray-700">Site Description</label>
                        <textarea id="site_description" name="site_description" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('site_description', $settings['site_description']) }}</textarea>
                        @error('site_description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-y border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Quiz Settings</h2>
                </div>

                <div class="grid gap-6 p-6 md:grid-cols-2">
                    <div>
                        <label for="quiz_questions_per_quiz" class="block text-sm font-medium text-gray-700">Questions Per Quiz</label>
                        <input id="quiz_questions_per_quiz" name="quiz_questions_per_quiz" type="number" min="1" max="50" required
                               value="{{ old('quiz_questions_per_quiz', $settings['quiz_questions_per_quiz']) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('quiz_questions_per_quiz') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="quiz_time_limit_seconds" class="block text-sm font-medium text-gray-700">Time Limit Seconds</label>
                        <input id="quiz_time_limit_seconds" name="quiz_time_limit_seconds" type="number" min="0" max="7200"
                               value="{{ old('quiz_time_limit_seconds', $settings['quiz_time_limit_seconds']) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <p class="mt-1 text-xs text-gray-500">Use 0 for no quiz time limit.</p>
                        @error('quiz_time_limit_seconds') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 px-6 py-4">
                    <x-primary-button>Save Settings</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
