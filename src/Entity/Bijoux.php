<?php

namespace App\Entity;

use App\Repository\BijouxRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BijouxRepository::class)]
class Bijoux
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $minerai = null;

    #[ORM\Column]
    private ?float $price = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    /**
     * @var Collection<int, PanierItem>
     */
    #[ORM\OneToMany(targetEntity: PanierItem::class, mappedBy: 'bijoux')]
    private Collection $panierItem;

    public function __construct()
    {
        $this->panierItem = new ArrayCollection();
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

    public function getMinerai(): ?string
    {
        return $this->minerai;
    }

    public function setMinerai(string $minerai): static
    {
        $this->minerai = $minerai;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return Collection<int, PanierItem>
     */
    public function getPanierItem(): Collection
    {
        return $this->panierItem;
    }

    public function addPanierItem(PanierItem $panierItem): static
    {
        if (!$this->panierItem->contains($panierItem)) {
            $this->panierItem->add($panierItem);
            $panierItem->setBijoux($this);
        }

        return $this;
    }

    public function removePanierItem(PanierItem $panierItem): static
    {
        if ($this->panierItem->removeElement($panierItem)) {
            // set the owning side to null (unless already changed)
            if ($panierItem->getBijoux() === $this) {
                $panierItem->setBijoux(null);
            }
        }

        return $this;
    }
}
