<?php

namespace App\Entity;

use App\Repository\EtudeEtConseilsRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity(repositoryClass: EtudeEtConseilsRepository::class)]
#[ORM\HasLifecycleCallbacks]
class EtudeEtConseils
{

    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;


    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(type: 'integer')]
    private ?int $nombreEtapes = null;

    #[ORM\OneToMany(mappedBy: 'etudeEtConseils', targetEntity: Etape::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $etapes;

    public function __construct()
    {
        $this->etapes = new ArrayCollection();
        $this->nombreEtapes = 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getNombreEtapes(): ?int
    {
        return $this->etapes->count();
    }

    public function setNombreEtapes(int $nombreEtapes): static
    {
        // This method is no longer needed since we calculate the number automatically
        return $this;
    }

    public function getEtapes(): Collection
    {
        return $this->etapes;
    }

    public function addEtape(Etape $etape): static
    {
        if (!$this->etapes->contains($etape)) {
            $this->etapes->add($etape);
            $etape->setEtudeEtConseils($this);
        }
        return $this;
    }

    public function removeEtape(Etape $etape): static
    {
        if ($this->etapes->removeElement($etape)) {
            // set the owning side to null (unless already changed)
            if ($etape->getEtudeEtConseils() === $this) {
                $etape->setEtudeEtConseils(null);
            }
        }
        return $this;
    }
}
