<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Emprunt;
use App\Entity\Livre;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@biblio.fr');
        $admin->setNom('Admin');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('user@biblio.fr');
        $user->setNom('Jean Dupont');
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        $user2 = new User();
        $user2->setEmail('marie@biblio.fr');
        $user2->setNom('Marie Martin');
        $user2->setPassword($this->hasher->hashPassword($user2, 'user123'));
        $manager->persist($user2);

        $categories = [];
        foreach ([
            ['Roman', 'Romans contemporains et feel-good'],
            ['Fantasy', 'Romans fantastiques et jeunesse'],
            ['Histoire', 'Ouvrages historiques'],
            ['Informatique', 'Programmation et technologies'],
        ] as [$nom, $desc]) {
            $c = new Categorie();
            $c->setNom($nom);
            $c->setDescription($desc);
            $manager->persist($c);
            $categories[] = $c;
        }

        $livresData = [
            ['Harry Potter à l\'école des sorciers', 'J.K. Rowling', 'Le jeune Harry découvre qu\'il est un sorcier et entre à Poudlard.', '1998-10-09', 1],
            ['Harry Potter et la Chambre des secrets', 'J.K. Rowling', 'Un mystère menace les élèves de Poudlard lors de la deuxième année.', '1999-03-23', 1],
            ['Harry Potter et le Prisonnier d\'Azkaban', 'J.K. Rowling', 'Sirius Black s\'est évadé d\'Azkaban et il cherche Harry.', '1999-10-07', 1],
            ['Tugdual, tome 1 : L\'Anneau de Pierre', 'Anne Plichota, Cendrine Wolf', 'Tugdual, jeune garçon parisien, découvre qu\'il possède des pouvoirs hors du commun.', '2013-10-17', 1],
            ['Tugdual, tome 2 : Les Pierres couchées', 'Anne Plichota, Cendrine Wolf', 'Tugdual continue son apprentissage dans un monde plein de secrets et de dangers.', '2014-10-16', 1],
            ['Oksa Pollock, tome 1 : L\'Inespérée', 'Anne Plichota, Cendrine Wolf', 'Oksa découvre ses origines et ses pouvoirs extraordinaires venus d\'Edéfia.', '2010-10-21', 1],
            ['Oksa Pollock, tome 2 : La Forêt des égarés', 'Anne Plichota, Cendrine Wolf', 'Oksa poursuit sa quête pour retrouver le monde d\'Edéfia.', '2010-11-18', 1],
            ['Le premier jour du reste de ma vie', 'Virginie Grimaldi', 'Marie, 40 ans, décide de tout quitter pour un tour du monde en croisière.', '2015-05-07', 0],
            ['Tu comprendras quand tu seras plus grande', 'Virginie Grimaldi', 'Julia, psychologue, s\'installe dans une maison de retraite.', '2016-05-04', 0],
            ['Il est grand temps de rallumer les étoiles', 'Virginie Grimaldi', 'Anna part à travers l\'Europe avec ses deux filles pour renouer avec elles.', '2018-05-03', 0],
            ['Quand nos souvenirs viendront danser', 'Virginie Grimaldi', 'Les habitants d\'une rue luttent contre le projet d\'expropriation de leur quartier.', '2019-05-02', 0],
            ['Sapiens', 'Yuval Noah Harari', 'Une brève histoire de l\'humanité, des origines à aujourd\'hui.', '2011-01-01', 2],
            ['Clean Code', 'Robert C. Martin', 'Guide de bonnes pratiques pour écrire un code propre et lisible.', '2008-08-01', 3],
        ];

        $livres = [];
        foreach ($livresData as [$titre, $auteur, $resume, $date, $catIdx]) {
            $l = new Livre();
            $l->setTitre($titre);
            $l->setAuteur($auteur);
            $l->setResume($resume);
            $l->setDatePublication(new \DateTime($date));
            $l->setCategorie($categories[$catIdx]);
            $l->setDisponible(true);
            $manager->persist($l);
            $livres[] = $l;
        }

        $e1 = new Emprunt();
        $e1->setUtilisateur($user);
        $e1->setLivre($livres[0]);
        $e1->setDateEmprunt(new \DateTime('-5 days'));
        $e1->setDateRetourPrevue(new \DateTime('+9 days'));
        $livres[0]->setDisponible(false);
        $manager->persist($e1);

        $e2 = new Emprunt();
        $e2->setUtilisateur($user);
        $e2->setLivre($livres[5]);
        $e2->setDateEmprunt(new \DateTime('-20 days'));
        $e2->setDateRetourPrevue(new \DateTime('-6 days'));
        $e2->setStatut(Emprunt::STATUT_RENDU);
        $manager->persist($e2);

        $e3 = new Emprunt();
        $e3->setUtilisateur($user2);
        $e3->setLivre($livres[7]);
        $e3->setDateEmprunt(new \DateTime('-2 days'));
        $e3->setDateRetourPrevue(new \DateTime('+12 days'));
        $livres[7]->setDisponible(false);
        $manager->persist($e3);

        $e4 = new Emprunt();
        $e4->setUtilisateur($user2);
        $e4->setLivre($livres[9]);
        $e4->setDateEmprunt(new \DateTime('-10 days'));
        $e4->setDateRetourPrevue(new \DateTime('+4 days'));
        $livres[9]->setDisponible(false);
        $manager->persist($e4);

        $manager->flush();
    }
}
