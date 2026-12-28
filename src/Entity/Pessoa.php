<?php

namespace App\Entity;

use App\Repository\PessoaRepository;
use Doctrine\ORM\Mapping as ORM;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PessoaRepository::class)]
#[UniqueEntity(fields: ['cpfCnpj'], message: 'Já existe uma pessoa com este CPF/CNPJ.')]
class Pessoa
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Informe o nome.')]
    private ?string $nome = null;

    #[ORM\Column(length: 18, unique: true)]
    #[Assert\NotBlank(message: 'Informe o CPF ou CNPJ.')]
    #[Assert\Regex(
        pattern: '/^(\d{11}|\d{14}|\d{3}\.\d{3}\.\d{3}-\d{2}|\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2})$/',
        message: 'Use CPF (000.000.000-00) ou CNPJ (00.000.000/0000-00), com ou sem pontuação.'
    )]
    private ?string $cpfCnpj = null;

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

    public function getCpfCnpj(): ?string
    {
        return $this->cpfCnpj;
    }

    public function setCpfCnpj(string $cpfCnpj): static
    {
        $this->cpfCnpj = $cpfCnpj;

        return $this;
    }
}
