<?php

namespace App\Entity;

use App\Repository\ProgArticleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProgArticleRepository::class)]
class ProgArticle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $program = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    // #[ORM\ManyToOne(targetEntity: Programs::class, inversedBy: 'articles')]
    // #[ORM\JoinColumn(name: "program_id", referencedColumnName: "id", nullable: false)]
    // private ?Programs $program = null;


    // public function getProgram(): ?Programs
    // {
    //     return $this->program;
    // }

    // public function setProgram(?Programs $program): self
    // {
    //     $this->program = $program;
    //     return $this;
    // }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProgram(): ?int
    {
        return $this->program;
    }

    public function setProgram(int $program): static
    {
        $this->program = $program;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }
}
