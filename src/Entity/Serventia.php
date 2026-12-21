<?php

namespace App\Entity;

use App\Repository\ServentiaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServentiaRepository::class)]
class Serventia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nome = null;

    #[ORM\ManyToOne(inversedBy: 'serventias')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Comarca $comarca = null;

    /**
     * @var Collection<int, Processo>
     */
    #[ORM\OneToMany(targetEntity: Processo::class, mappedBy: 'serventia')]
    private Collection $processos;

    public function __construct()
    {
        $this->processos = new ArrayCollection();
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

    public function getComarca(): ?Comarca
    {
        return $this->comarca;
    }

    public function setComarca(?Comarca $comarca): static
    {
        $this->comarca = $comarca;

        return $this;
    }

    /**
     * @return Collection<int, Processo>
     */
    public function getProcessos(): Collection
    {
        return $this->processos;
    }

    public function addProcesso(Processo $processo): static
    {
        if (!$this->processos->contains($processo)) {
            $this->processos->add($processo);
            $processo->setServentia($this);
        }

        return $this;
    }

    public function removeProcesso(Processo $processo): static
    {
        if ($this->processos->removeElement($processo)) {
            // set the owning side to null (unless already changed)
            if ($processo->getServentia() === $this) {
                $processo->setServentia(null);
            }
        }

        return $this;
    }
}
