<?php

namespace App\Entity;

use App\Repository\ProcessoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoRepository::class)]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25)]
    private ?string $numero = null;

    #[ORM\Column(length: 100)]
    private ?string $classe = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dataDistribuicao = null;

    #[ORM\Column(length: 30)]
    private ?string $situacao = null;

    #[ORM\ManyToOne(inversedBy: 'processos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Serventia $serventia = null;

    /**
     * @var Collection<int, Parte>
     */
    #[ORM\OneToMany(targetEntity: Parte::class, mappedBy: 'processo', orphanRemoval: true)]
    private Collection $partes;

    public function __construct()
    {
        $this->partes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = $numero;

        return $this;
    }

    public function getClasse(): ?string
    {
        return $this->classe;
    }

    public function setClasse(string $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    public function getDataDistribuicao(): ?\DateTimeImmutable
    {
        return $this->dataDistribuicao;
    }

    public function setDataDistribuicao(\DateTimeImmutable $dataDistribuicao): static
    {
        $this->dataDistribuicao = $dataDistribuicao;

        return $this;
    }

    public function getSituacao(): ?string
    {
        return $this->situacao;
    }

    public function setSituacao(string $situacao): static
    {
        $this->situacao = $situacao;

        return $this;
    }

    public function getServentia(): ?Serventia
    {
        return $this->serventia;
    }

    public function setServentia(?Serventia $serventia): static
    {
        $this->serventia = $serventia;

        return $this;
    }

    /**
     * @return Collection<int, Parte>
     */
    public function getPartes(): Collection
    {
        return $this->partes;
    }

    public function addParte(Parte $parte): static
    {
        if (!$this->partes->contains($parte)) {
            $this->partes->add($parte);
            $parte->setProcesso($this);
        }

        return $this;
    }

    public function removeParte(Parte $parte): static
    {
        if ($this->partes->removeElement($parte)) {
            // set the owning side to null (unless already changed)
            if ($parte->getProcesso() === $this) {
                $parte->setProcesso(null);
            }
        }

        return $this;
    }
}
