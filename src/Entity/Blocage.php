<?php

namespace App\Entity;

use App\Repository\BlocageRepository;
use Doctrine\ORM\Mapping as ORM;

// Un profil ne peut bloquer qu'une seule fois le même profil.
#[ORM\Entity(repositoryClass: BlocageRepository::class)]
#[ORM\UniqueConstraint(name: 'blocage_unique', columns: ['bloqueur_id', 'bloque_id'])]
class Blocage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Le bloqueur est la personne qui décide de bloquer.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Profil $bloqueur = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Profil $bloque = null;

    public function getId(): ?int { return $this->id; }
    public function getBloqueur(): ?Profil { return $this->bloqueur; }
    public function getBloque(): ?Profil { return $this->bloque; }

    public function setBloqueur(Profil $profil): static
    {
        $this->bloqueur = $profil;
        return $this;
    }

    public function setBloque(Profil $profil): static
    {
        $this->bloque = $profil;
        return $this;
    }
}
