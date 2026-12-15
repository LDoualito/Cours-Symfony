<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('poids', [$this, 'formatPoids']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('categorie_prise', [$this, 'categoriePrise']),
        ];
    }

    /**
     * Affiche un poids en grammes sous le kilo, en kilos au-dessus.
     */
    public function formatPoids(float $kg): string
    {
        if ($kg < 1) {
            return number_format($kg * 1000, 0, ',', ' ') . ' g';
        }

        // 2 décimales comme dans le formulaire, sans les zéros inutiles (4,20 devient 4,2)
        return rtrim(rtrim(number_format($kg, 2, ',', ' '), '0'), ',') . ' kg';
    }

    /**
     * Classe une prise selon son poids.
     */
    public function categoriePrise(float $kg): string
    {
        return match (true) {
            $kg >= 10 => 'Trophée',
            $kg >= 3 => 'Belle prise',
            default => 'Petite prise',
        };
    }
}
