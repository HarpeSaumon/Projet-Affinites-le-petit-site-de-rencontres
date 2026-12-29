<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use App\Entity\Profil;
use Doctrine\ORM\EntityManagerInterface;

#[AsCommand(
    name: 'app:charger-profils',
    description: 'Add a short description for your command',
)]
class ChargerProfilsCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }
    protected function execute(InputInterface $input,
    OutputInterface $output): int
    {
        $donnees = [
        ["Lune29", "1998-05-12", "Brest", "Cinéma et randonnée."],
        ["Pixel35", "1995-11-03", "Rennes", "Jeux et cuisine."],
        ["Maree29", "2000-02-18", "Brest", "Musique et voile."],
        ["Escapade29", "1993-08-21", "Quimper", "Voyages et lecture."],
        ["Galette29", "1999-04-26", "Quimper", "Cuisine et arts visuels."],
        ["Rando29", "1997-09-14", "Brest", "Randonnée et photographie."],
        ["Pixel35Art", "2001-12-05", "Rennes", "Jeux vidéo et dessin."],
        ["Marin29", "2006-03-30", "Brest", "Voile et musique."],
        ["29Travelz", "1994-07-19", "Quimper", "Voyages et écriture."],
        ["Cuisine35", "1998-10-11", "Rennes", "Cuisine et cinéma."],

        ];
        // Ne recrée pas un profil dont le pseudo existe déjà.
        $repo = $this->em->getRepository(Profil::class);
        foreach ($donnees as [$pseudo, $date, $ville, $description]) {
            if ($repo->findOneBy(["pseudo" => $pseudo])) {
                continue;
            }
            $profil = new Profil();
            $profil->setPseudo($pseudo);
            $profil->setDateNaissance(new \DateTimeImmutable($date));
            $profil->setVille($ville);
            $profil->setDescription($description);
            $this->em->persist($profil);
        }
        $this->em->flush();
        $output->writeln("Profils enregistrés.");
        return Command::SUCCESS;
    }
}
