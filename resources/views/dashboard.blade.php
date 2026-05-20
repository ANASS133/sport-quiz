<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">{{ __('Total Quizzes') }}</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $total_quizzes }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">{{ __('Average Score') }}</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $average_score }}%</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">{{ __('Highest Score') }}</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900">
                            {{ $highest_score_record ? (int) round($highest_score_record->score_percentage) . '%' : '0%' }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $highest_score_record?->category?->name ?? __('No quizzes yet') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Recent Activity') }}</h3>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        {{ __('Category') }}
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        {{ __('Score') }}
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        {{ __('Time Taken') }}
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        {{ __('Date') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @if ($recent_attempts->isEmpty())
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                            {{ __('No recent activity found') }}
                                        </td>
                                    </tr>
                                @else
                                    @foreach ($recent_attempts as $attempt)
                                        <tr>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-gray-900">
                                                {{ $attempt->category?->name ?? __('Mixed Quiz') }}
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                                {{ (int) round($attempt->score_percentage) }}%
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                                {{ $attempt->time_taken_seconds === null ? __('N/A') : gmdate($attempt->time_taken_seconds >= 3600 ? 'H:i:s' : 'i:s', $attempt->time_taken_seconds) }}
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                                {{ $attempt->created_at?->format('M j, Y g:i A') ?? __('N/A') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
