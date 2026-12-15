<?php

namespace App\Tests\Twig;

use App\Twig\AppExtension;
use PHPUnit\Framework\TestCase;

class AppExtensionTest extends TestCase
{
    // Sous 1 kg, le poids doit s'afficher en grammes
    public function testFormatPoidsEnGrammes(): void
    {
        $extension = new AppExtension();

        $resultat = $extension->formatPoids(0.45);

        $this->assertEquals('450 g', $resultat);
    }

    // A partir de 1 kg, le poids doit s'afficher en kilos avec une virgule
    public function testFormatPoidsEnKilos(): void
    {
        $extension = new AppExtension();

        $this->assertEquals('4,2 kg', $extension->formatPoids(4.2));
        $this->assertEquals('4,25 kg', $extension->formatPoids(4.25));
        $this->assertEquals('10 kg', $extension->formatPoids(10));
    }

    public function testCategoriePrise(): void
    {
        $extension = new AppExtension();

        $this->assertEquals('Petite prise', $extension->categoriePrise(1));
        $this->assertEquals('Belle prise', $extension->categoriePrise(3));
        $this->assertEquals('Trophée', $extension->categoriePrise(12.5));
    }
}
