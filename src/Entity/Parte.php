<?php

namespace App\Entity;

use App\Repository\ParteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParteRepository::class)]
class Parte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'partes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Processo $processo = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pessoa $pessoa = null;

    #[ORM\Column(length: 10)]
    private ?string $polo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProcesso(): ?Processo
    {
        return $this->processo;
    }

    public function setProcesso(?Processo $processo): static
    {
        $this->processo = $processo;

        return $this;
    }

    public function getPessoa(): ?Pessoa
    {
        return $this->pessoa;
    }

    public function setPessoa(?Pessoa $pessoa): static
    {
        $this->pessoa = $pessoa;

        return $this;
    }

    public function getPolo(): ?string
    {
        return $this->polo;
    }

    public function setPolo(string $polo): static
    {
        $this->polo = $polo;

        return $this;
    }
}
