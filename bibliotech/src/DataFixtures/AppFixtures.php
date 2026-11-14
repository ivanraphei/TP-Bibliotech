<?php

namespace App\DataFixtures;

use App\Entity\Livre;
use App\Entity\Adherent;
use App\Entity\Emprunt;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // 4.1 Les données de livres: [titre, auteur, genre,annee, exemplaires].
        $livresData = [
            ['1984', 'George Orwell', 'Science-fiction', 1949, 3],
            ['Dune', 'Frank Herbert', 'Science-fiction', 1965, 2],
            ['Fondation', 'Isaac Asimov', 'Science-fiction', 1951, 2],
            ['Germinal', 'Émile Zola', 'Roman', 1885, 3],
            ["L'Étranger", 'Albert Camus', 'Roman', 1942, 2],
            ['Le Chien des Baskerville', 'Arthur Conan Doyle', 'Policier', 1902, 2],
            ['Le Comte de Monte-Cristo', 'Alexandre Dumas', 'Aventure', 1844, 2],
            ["Le Crime de l'Orient-Express", 'Agatha Christie', 'Policier', 1934, 3],
            ['Le Tour du monde en 80 jours', 'Jules Verne', 'Aventure', 1872, 4],
            ['Les Misérables', 'Victor Hugo', 'Roman', 1862, 2],
            ['Madame Bovary', 'Gustave Flaubert', 'Roman', 1857, 1],
            ['Vingt mille lieues sous les mers', 'Jules Verne', 'Aventure', 1870, 3]
        ];
        
        $livres = [];
        foreach ($livresData as [$titre, $auteur, $genre, $annee, $exemplaires]) {
            $livre = new Livre();
            $livre->setTitre($titre)
            ->setAuteur($auteur)
            ->setGenre($genre)
            ->setAnnee($annee)
            ->setExemplaires($exemplaires)
            ->setResume($faker->paragraph())
            ->setCouverture('https://placehold.co/400x600?text=' . urlencode($titre));
            
            $manager->persist($livre);
            $livres[] = $livre;
        }
        
        // 4.2 Adhérents (20) générés par Faker en français : nom, ville et email unique.
        $adherents = [];
        for ($i = 0; $i < 20; $i++) {
            $adherent = new Adherent();
            $adherent->setNom($faker->name());
            $adherent->setVille($faker->city());
            $adherent->setEmail($faker->unique()->safeEmail());

            $manager->persist($adherent);
            $adherents[] = $adherent;
        }
        
        // 4.3 Emprunts(60), chacun avec un adhérent et un livre tirés au hasard.
        for ($i = 0; $i < 60; $i++) {
            $emprunt = new Emprunt();
            
            $dateEmprunt = \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-6 months', 'now')
            );
            $emprunt->setDateEmprunt($dateEmprunt);
            $livre = $faker->randomElement($livres);
            
            // rendu 7 fois sur 10, ou forcément rendu si plus aucun exemplaire disponible
            if ($faker->boolean(70) || !$livre->estDisponible()) {
                $emprunt->setDateRetour(
                    $dateEmprunt->modify('+' . $faker->numberBetween(7, 30) . ' days')
                );
            }
            $emprunt->setAdherent($faker->randomElement($adherents));
            $livre->addEmprunt($emprunt);
            $manager->persist($emprunt);
        }
        $manager->flush();
    }
}