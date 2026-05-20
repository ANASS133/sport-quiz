<?php

namespace App\Support;

use App\Models\Category;

final class SportCategoryThemes
{
    private const DEFAULT = [
        'icon' => 'fa-solid fa-trophy',
        'badge' => 'bg-indigo-100 text-indigo-700 ring-indigo-200',
        'card' => 'hover:border-indigo-300 hover:ring-indigo-100',
        'title' => 'group-hover:text-indigo-700',
        'accent' => 'text-indigo-600',
        'progress' => 'bg-indigo-600',
        'soft' => 'bg-indigo-50 text-indigo-700',
    ];

    private const THEMES = [
        'football' => [
            'icon' => 'fa-solid fa-futbol',
            'badge' => 'bg-green-100 text-green-700 ring-green-200',
            'card' => 'hover:border-green-300 hover:ring-green-100',
            'title' => 'group-hover:text-green-700',
            'accent' => 'text-green-600',
            'progress' => 'bg-green-600',
            'soft' => 'bg-green-50 text-green-700',
        ],
        'basketball' => [
            'icon' => 'fa-solid fa-basketball',
            'badge' => 'bg-orange-100 text-orange-700 ring-orange-200',
            'card' => 'hover:border-orange-300 hover:ring-orange-100',
            'title' => 'group-hover:text-orange-700',
            'accent' => 'text-orange-600',
            'progress' => 'bg-orange-500',
            'soft' => 'bg-orange-50 text-orange-700',
        ],
        'tennis' => [
            'icon' => 'fa-solid fa-table-tennis',
            'badge' => 'bg-lime-100 text-lime-700 ring-lime-200',
            'card' => 'hover:border-lime-300 hover:ring-lime-100',
            'title' => 'group-hover:text-lime-700',
            'accent' => 'text-lime-700',
            'progress' => 'bg-lime-500',
            'soft' => 'bg-lime-50 text-lime-700',
        ],
        'formula-1' => [
            'icon' => 'fa-solid fa-flag-checkered',
            'badge' => 'bg-red-100 text-red-700 ring-red-200',
            'card' => 'hover:border-red-300 hover:ring-red-100',
            'title' => 'group-hover:text-red-700',
            'accent' => 'text-red-600',
            'progress' => 'bg-red-600',
            'soft' => 'bg-red-50 text-red-700',
        ],
        'olympics' => [
            'icon' => 'fa-solid fa-medal',
            'badge' => 'bg-blue-100 text-blue-700 ring-yellow-200',
            'card' => 'hover:border-blue-300 hover:ring-yellow-100',
            'title' => 'group-hover:text-blue-700',
            'accent' => 'text-blue-700',
            'progress' => 'bg-blue-600',
            'soft' => 'bg-yellow-50 text-blue-700',
        ],
        'cricket' => [
            'icon' => 'fa-solid fa-baseball',
            'badge' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            'card' => 'hover:border-emerald-300 hover:ring-emerald-100',
            'title' => 'group-hover:text-emerald-700',
            'accent' => 'text-emerald-700',
            'progress' => 'bg-emerald-600',
            'soft' => 'bg-emerald-50 text-emerald-700',
        ],
        'boxing' => [
            'icon' => 'fa-solid fa-hand-fist',
            'badge' => 'bg-rose-100 text-rose-700 ring-rose-200',
            'card' => 'hover:border-rose-300 hover:ring-rose-100',
            'title' => 'group-hover:text-rose-700',
            'accent' => 'text-rose-600',
            'progress' => 'bg-rose-600',
            'soft' => 'bg-rose-50 text-rose-700',
        ],
        'rugby' => [
            'icon' => 'fa-solid fa-football',
            'badge' => 'bg-sky-100 text-sky-700 ring-sky-200',
            'card' => 'hover:border-sky-300 hover:ring-sky-100',
            'title' => 'group-hover:text-sky-700',
            'accent' => 'text-sky-700',
            'progress' => 'bg-sky-600',
            'soft' => 'bg-sky-50 text-sky-700',
        ],
    ];

    public const ALLOWED_COLORS = [
        'green', 'orange', 'lime', 'red', 'blue', 'indigo', 'emerald', 'rose', 'sky',
    ];

    /**
     * @return array<string, array<string, string>>
     */
    public static function all(): array
    {
        return self::THEMES;
    }

    /**
     * @return array<string, string>
     */
    public static function for(Category|string|null $category): array
    {
        if ($category instanceof Category) {
            if (!empty($category->icon) && !empty($category->color)) {
                return self::buildTheme($category->icon, $category->color);
            }
            $slug = $category->slug;
        } else {
            $slug = $category;
        }

        return self::THEMES[$slug] ?? self::DEFAULT;
    }

    /**
     * Build a theme array dynamically from an icon class and a Tailwind color name.
     * Color must be one of ALLOWED_COLORS so the classes exist in the Tailwind safelist.
     *
     * @return array<string, string>
     */
    private static function buildTheme(string $icon, string $color): array
    {
        if (!in_array($color, self::ALLOWED_COLORS, true)) {
            return ['icon' => $icon] + self::DEFAULT;
        }

        return [
            'icon'     => $icon,
            'badge'    => "bg-{$color}-100 text-{$color}-700 ring-{$color}-200",
            'card'     => "hover:border-{$color}-300 hover:ring-{$color}-100",
            'title'    => "group-hover:text-{$color}-700",
            'accent'   => "text-{$color}-600",
            'progress' => "bg-{$color}-600",
            'soft'     => "bg-{$color}-50 text-{$color}-700",
        ];
    }
}
