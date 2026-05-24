@php
    $links = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ['label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
        ['label' => 'Results', 'route' => 'admin.results.index', 'active' => 'admin.results.*'],
        ['label' => 'Analytics', 'route' => 'admin.analytics.index', 'active' => 'admin.analytics.*'],
        ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => ['admin.categories.*', 'admin.questions.*']],
        ['label' => 'Settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
    ];
@endphp

<nav class="mb-6 overflow-x-auto border-b border-gray-200">
    <div class="flex min-w-max gap-6">
        @foreach ($links as $link)
            @php $patterns = (array) $link['active']; @endphp
            <a href="{{ route($link['route']) }}"
               class="-mb-px border-b-2 px-1 pb-3 text-sm font-medium transition
                    {{ request()->routeIs(...$patterns) ? 'border-indigo-600 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</nav>
