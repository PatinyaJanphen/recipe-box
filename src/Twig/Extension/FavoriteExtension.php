<?php

namespace App\Twig\Extension;

use App\Entity\Recipe;
use App\Entity\User;
use App\Repository\FavoriteRepository;
use App\Twig\Runtime\FavoriteExtensionRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class FavoriteExtension extends AbstractExtension
{
    public function __construct(private FavoriteRepository $favoriteRepository) {}

    public function getFilters(): array
    {
        return [
            new TwigFilter('filter_name', [FavoriteExtensionRuntime::class, 'doSomething']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('is_favorited', [$this, 'isFavorited']),
        ];
    }

    public function isFavorited(Recipe $recipe, ?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->favoriteRepository->count([
            'user' => $user,
            'recipe' => $recipe,
        ]) > 0;
    }
}
