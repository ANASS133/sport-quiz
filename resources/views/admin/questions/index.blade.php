<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <x-breadcrumbs :items="[
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Categories', 'url' => route('admin.categories.index')],
                ['label' => $category->name],
                ['label' => 'Questions'],
            ]" />
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.categories.questions.export', $category) }}"
                   class="inline-flex items-center px-4 py-2 bg-white text-gray-700 text-xs font-semibold uppercase tracking-widest rounded-md border border-gray-300 hover:bg-gray-50">
                    Export CSV
                </a>
                <a href="{{ route('admin.categories.questions.create', $category) }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-indigo-700">
                    + New Question
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-6 grid gap-4 lg:grid-cols-3">
                <form method="GET" action="{{ route('admin.categories.questions.index', $category) }}"
                      class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm lg:col-span-2">
                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="md:col-span-2">
                            <label for="search" class="block text-sm font-medium text-gray-700">Search Questions</label>
                            <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}"
                                   placeholder="Question or answer text"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="difficulty" class="block text-sm font-medium text-gray-700">Difficulty</label>
                            <select id="difficulty" name="difficulty"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Any difficulty</option>
                                @foreach (['easy', 'medium', 'hard'] as $level)
                                    <option value="{{ $level }}" @selected(($filters['difficulty'] ?? '') === $level)>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-3">
                        <x-primary-button>Filter</x-primary-button>
                        <a href="{{ route('admin.categories.questions.index', $category) }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.categories.questions.import', $category) }}" enctype="multipart/form-data"
                      class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    @csrf
                    <label for="import_file" class="block text-sm font-medium text-gray-700">Bulk Import</label>
                    <input id="import_file" name="import_file" type="file" accept=".csv,.json,text/csv,application/json" required
                           class="mt-1 block w-full text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-2 text-xs text-gray-500">CSV headers: question_text, difficulty, answer_1..answer_4, correct_answer.</p>
                    <div class="mt-4">
                        <x-secondary-button>Import</x-secondary-button>
                    </div>
                </form>
            </div>

            <form id="bulk-delete-form"
                  method="POST"
                  action="{{ route('admin.categories.questions.bulk-destroy', $category) }}"
                  onsubmit="return confirm('Delete the selected questions?');">
                @csrf
                @method('DELETE')
            </form>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex flex-col gap-3 border-b border-gray-100 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-gray-500">{{ $questions->total() }} questions found.</p>
                    <button type="submit"
                            form="bulk-delete-form"
                            class="inline-flex items-center justify-center rounded-md border border-red-200 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-red-700 hover:bg-red-50">
                        Delete Selected
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    <span class="sr-only">Select</span>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Question</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Difficulty</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Answers</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($questions as $question)
                                <tr>
                                    <td class="px-4 py-4 text-sm">
                                        <input form="bulk-delete-form"
                                               type="checkbox"
                                               name="question_ids[]"
                                               value="{{ $question->id }}"
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-900">{{ $question->question_text }}</td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                            @if($question->difficulty === 'easy') bg-green-100 text-green-800
                                            @elseif($question->difficulty === 'medium') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($question->difficulty) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $question->answers_count }}</td>
                                    <td class="px-4 py-4 text-right text-sm space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.questions.edit', $question) }}" class="text-gray-700 hover:text-gray-900">Edit</a>
                                        <form action="{{ route('admin.questions.destroy', $question) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Delete this question?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                        No questions in this category yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $questions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
