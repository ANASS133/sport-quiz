<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Analytics'],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            <div class="grid gap-4 md:grid-cols-4">
                @foreach ([
                    'Attempts' => number_format($summary['attempts']),
                    'Average Score' => $summary['average_score'].'%',
                    'Perfect Scores' => number_format($summary['perfect_scores']),
                    'Average Time' => $summary['average_time'] > 0 ? gmdate($summary['average_time'] >= 3600 ? 'H:i:s' : 'i:s', $summary['average_time']) : 'N/A',
                ] as $label => $value)
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 xl:grid-cols-2">
                <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">Most Popular Categories</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @php $maxAttempts = max($popularCategories->max('quiz_results_count') ?? 0, 1); @endphp
                        @forelse ($popularCategories as $category)
                            <div class="px-6 py-4">
                                <div class="flex items-center justify-between gap-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $category->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $category->quiz_results_count }} attempts &middot; {{ (int) round($category->quiz_results_avg_score_percentage ?? 0) }}% avg</p>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full bg-indigo-600" style="width: {{ ($category->quiz_results_count / $maxAttempts) * 100 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center text-sm text-gray-500">No category activity yet.</div>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">Hardest Categories</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($hardestCategories as $category)
                            <div class="flex items-center justify-between px-6 py-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $category->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $category->quiz_results_count }} attempts</p>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ (int) round($category->quiz_results_avg_score_percentage) }}% avg</span>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center text-sm text-gray-500">No category scores yet.</div>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="mt-8 grid gap-6 xl:grid-cols-3">
                <section class="rounded-lg border border-gray-200 bg-white shadow-sm xl:col-span-2">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">Most Missed Questions</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Question</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Misses</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Attempts</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Miss Rate</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($mostMissedQuestions as $question)
                                    <tr>
                                        <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ Str::limit($question->question_text, 120) }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $question->misses }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $question->attempts }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ (int) round($question->miss_rate) }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">Question-level analytics will appear after new quizzes are completed.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">Score Distribution</h2>
                    </div>
                    <div class="space-y-4 p-6">
                        @php $maxBand = max(max($scoreBands ?: [0]), 1); @endphp
                        @foreach ($scoreBands as $band => $count)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-gray-700">{{ $band }}</span>
                                    <span class="text-gray-500">{{ $count }}</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full bg-indigo-600" style="width: {{ ($count / $maxBand) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <section class="mt-8 rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Last 14 Days</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Attempts</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Average Score</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($recentTrend as $day)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($day->date)->format('M j, Y') }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $day->attempts }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ (int) round($day->average_score) }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">No recent quiz attempts.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
