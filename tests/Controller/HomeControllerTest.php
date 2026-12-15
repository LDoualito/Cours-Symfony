<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    // On vérifie que la page d'accueil répond bien avec un code 200
    public function testPageAccueil(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertEquals(200, $client->getResponse()->getStatusCode());
    }

    // Le nom passé dans l'URL doit apparaitre dans le titre avec une majuscule
    public function testPageHello(): void
    {
        $client = static::createClient();
        $client->request('GET', '/hello/doual');

        $this->assertEquals(200, $client->getResponse()->getStatusCode());
        $this->assertSelectorTextContains('h1', 'Bonjour Doual');
    }
}
