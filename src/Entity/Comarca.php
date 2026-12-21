<?php

namespace App\Entity;

use App\Repository\ComarcaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ComarcaRepository::class)]
class Comarca
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nome = null;

    /**
     * @var Collection<int, Serventia>
     */
    #[ORM\OneToMany(targetEntity: Serventia::class, mappedBy: 'comarca')]
    private Collection $serventias;

    public function __construct()
    {
        $this->serventias = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(string $nome): static
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * @return Collection<int, Serventia>
     */
    public function getServentias(): Collection
    {
        return $this->serventias;
    }

    public function addServentia(Serventia $serventia): static
    {
        if (!$this->serventias->contains($serventia)) {
            $this->serventias->add($serventia);
            $serventia->setComarca($this);
        }

        return $this;
    }

    public function removeServentia(Serventia $serventia): static
    {
        if ($this->serventias->removeElement($serventia)) {
            // set the owning side to null (unless already changed)
            if ($serventia->getComarca() === $this) {
                $serventia->setComarca(null);
            }
        }

        return $this;
    }
}
