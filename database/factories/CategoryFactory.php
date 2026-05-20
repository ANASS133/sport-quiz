<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Sport category slugs for realistic defaults.
     */
    private const SPORT_CATEGORIES = [
        'football'    => ['Football', 'The beautiful game — leagues, World Cup, and legendary players.'],
        'basketball'  => ['Basketball', 'NBA, EuroLeague, and the global growth of hoops.'],
        'tennis'      => ['Tennis', 'Grand Slams, ATP/WTA tours, and iconic rivalries.'],
        'olympics'    => ['Olympics', 'The Summer and Winter Games across all disciplines.'],
        'formula-1'   => ['Formula 1', 'Grand Prix racing, teams, drivers, and championship battles.'],
        'cricket'     => ['Cricket', 'Test matches, ODIs, T20 World Cups, and legendary batsmen.'],
        'boxing'      => ['Boxing', 'Heavyweight history, world titles, and legendary fights.'],
        'rugby'       => ['Rugby', 'Union, League, Six Nations, and the Rugby World Cup.'],
    ];

    protected ?string $index = null;

    public function definition(): array
    {
        // Cycle through the predefined sport categories if no index set.
        $keys   = array_keys(self::SPORT_CATEGORIES);
        $slug   = $keys[$this->index ?? array_rand($keys)];
        [$name, $desc] = self::SPORT_CATEGORIES[$slug];

        return [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $desc,
        ];
    }

    /**
     * Pick a specific category by slug.
     */
    public function slug(string $slug): static
    {
        return $this->state(function () use ($slug): array {
            $data = self::SPORT_CATEGORIES[$slug] ?? self::SPORT_CATEGORIES['football'];

            return [
                'name' => $data[0],
                'slug' => $slug,
                'description' => $data[1],
            ];
        });
    }

    /**
     * Pick a category by index in the SPORT_CATEGORIES array.
     */
    public function index(int $i): static
    {
        $this->index = $i;
        $keys   = array_keys(self::SPORT_CATEGORIES);
        $slug   = $keys[$i] ?? $keys[0];
        [$name, $desc] = self::SPORT_CATEGORIES[$slug];

        return $this->state(fn (): array => [
            'name' => $name,
            'slug' => $slug,
            'description' => $desc,
        ]);
    }
}
