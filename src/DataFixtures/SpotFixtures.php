<?php

namespace App\DataFixtures;

use App\Entity\Commentaire;
use App\Entity\Prise;
use App\Entity\Spot;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class SpotFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private string $photosDirectory,
    ) {
    }

    // Les fixtures sont chargées par ordre alphabétique : sans ça, SpotFixtures
    // passerait avant UserFixtures et les auteurs des prises n'existeraient pas encore
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $listeSpots = [
            ['nom' => 'Lac du Der', 'typeEau' => 'Lac', 'photo' => 'spot-lac.webp', 'description' => "Le plus grand lac artificiel de France. Beaucoup de brochets et de sandres, attention au vent."],
            ['nom' => 'Étang de la Forge', 'typeEau' => 'Étang', 'photo' => 'spot-etang.webp', 'description' => "Petit étang calme, idéal pour la carpe et le gardon."],
            ['nom' => 'La Moselle à Pont-à-Mousson', 'typeEau' => 'Rivière', 'photo' => 'spot-riviere.webp', 'description' => "Courant assez fort, bons postes près des piles du pont."],
            ['nom' => 'Canal de la Marne au Rhin', 'typeEau' => 'Canal', 'photo' => 'spot-canal.webp', 'description' => null],
        ];

        // On garde les spots créés dans un tableau pour pouvoir y rattacher des prises ensuite
        $spots = [];

        foreach ($listeSpots as $infos) {
            $spot = new Spot();
            $spot->setNom($infos['nom']);
            $spot->setTypeEau($infos['typeEau']);
            $spot->setDescription($infos['description']);
            $spot->setPhoto($this->copierPhoto($infos['photo']));

            $manager->persist($spot);
            $spots[] = $spot;
        }

        // Quelques prises de démo, l'index correspond à la position du spot dans $spots
        $listePrises = [
            ['espece' => 'Brochet', 'poids' => 6.8, 'spot' => 0, 'auteur' => 'Jean', 'photo' => 'brochet.webp', 'date' => '2026-10-12', 'record' => true, 'commentaire' => 'Pris au leurre souple en bordure de roseaux.'],
            ['espece' => 'Sandre', 'poids' => 2.4, 'spot' => 0, 'auteur' => 'Marie', 'photo' => 'sandre.webp', 'date' => '2026-10-19', 'record' => false, 'commentaire' => null],
            ['espece' => 'Carpe commune', 'poids' => 12.3, 'spot' => 1, 'auteur' => 'Paul', 'photo' => 'carpe.webp', 'date' => '2026-09-28', 'record' => true, 'commentaire' => 'Combat de 20 minutes, remise à l\'eau.'],
            ['espece' => 'Gardon', 'poids' => 0.35, 'spot' => 1, 'auteur' => 'Jean', 'photo' => 'gardon.jpg', 'date' => '2026-11-02', 'record' => false, 'commentaire' => null],
            ['espece' => 'Perche', 'poids' => 0.6, 'spot' => 2, 'auteur' => 'Marie', 'photo' => 'perche.webp', 'date' => '2026-11-08', 'record' => false, 'commentaire' => 'Au pied du pont, petite cuillère.'],
        ];

        $prises = [];

        foreach ($listePrises as $infos) {
            $prise = new Prise();
            $prise->setEspece($infos['espece']);
            $prise->setPoids($infos['poids']);
            $prise->setSpot($spots[$infos['spot']]);
            $prise->setAuteur($this->getReference('user_' . $infos['auteur'], User::class));
            $prise->setDate(new \DateTime($infos['date']));
            $prise->setRecord($infos['record']);
            $prise->setCommentaire($infos['commentaire']);
            $prise->setPhoto($this->copierPhoto($infos['photo']));

            $manager->persist($prise);
            $prises[] = $prise;
        }

        // Quelques commentaires de démo : [index de la prise, auteur, texte]
        $listeCommentaires = [
            [0, 'Marie', 'Superbe brochet ! Tu pêchais à quelle profondeur ?'],
            [0, 'Jean', 'Environ 2 mètres, le long des roseaux.'],
            [2, 'Jean', 'Belle carpe, bravo pour la remise à l\'eau.'],
        ];

        foreach ($listeCommentaires as $infos) {
            $commentaire = new Commentaire();
            $commentaire->setPrise($prises[$infos[0]]);
            $commentaire->setAuteur($this->getReference('user_' . $infos[1], User::class));
            $commentaire->setContenu($infos[2]);
            $commentaire->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($commentaire);
        }

        $manager->flush();
    }

    // Copie une image de démo (dossier images/ à côté de ce fichier) dans le dossier des uploads
    private function copierPhoto(string $nomFichier): string
    {
        if (!is_dir($this->photosDirectory)) {
            mkdir($this->photosDirectory, 0777, true);
        }

        copy(__DIR__ . '/images/' . $nomFichier, $this->photosDirectory . '/' . $nomFichier);

        return $nomFichier;
    }
}
