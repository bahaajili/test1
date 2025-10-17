<?php

namespace App\Entity;

use App\Repository\UsineBahaajiliRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsineBahaajiliRepository::class)]
class UsineBahaajili
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbMateriel = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateProduction = null;

    #[ORM\Column]
    private ?bool $statut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getNbMateriel(): ?int
    {
        return $this->nbMateriel;
    }

    public function setNbMateriel(?int $nbMateriel): static
    {
        $this->nbMateriel = $nbMateriel;
        return $this;
    }

    public function getDateProduction(): ?\DateTime
    {
        return $this->dateProduction;
    }

    public function setDateProduction(?\DateTime $dateProduction): static
    {
        $this->dateProduction = $dateProduction;
        return $this;
    }

    public function getStatut(): ?bool
    {
        return $this->statut;
    }

    public function setStatut(bool $statut): static
    {
        $this->statut = $statut;
        return $this;
    }
}
