<?php

namespace App\Entity;

use App\Repository\EtapeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtapeRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Etape
{
    public function __construct(?EtudeEtConseils $etudeEtConseils = null)
    {
        $this->etudeEtConseils = $etudeEtConseils;
        if ($etudeEtConseils) {
            $etudeEtConseils->addEtape($this);
        }
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $num = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'etapes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?EtudeEtConseils $etudeEtConseils = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNum(): ?int
    {
        return $this->num;
    }

    public function setNum(?int $num): self
    {
        $this->num = $num;
        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getEtudeEtConseils(): ?EtudeEtConseils
    {
        return $this->etudeEtConseils;
    }

    public function setEtudeEtConseils(?EtudeEtConseils $etudeEtConseils): self
    {
        if ($this->etudeEtConseils !== $etudeEtConseils) {
            if ($this->etudeEtConseils) {
                $this->etudeEtConseils->removeEtape($this);
            }
            $this->etudeEtConseils = $etudeEtConseils;
            if ($etudeEtConseils) {
                $etudeEtConseils->addEtape($this);
            }
        }
        return $this;
    }
}
