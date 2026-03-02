<?php

namespace App\Entity;

use App\Repository\ArticleImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleImageRepository::class)]
class ArticleImage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $progarticle = null;

    #[ORM\Column(length: 5000)]
    private ?string $image = null;

    // #[ORM\ManyToOne(targetEntity: ProgArticle::class, inversedBy: 'images')]
    // #[ORM\JoinColumn(name: "article_id", referencedColumnName: "id", nullable: false)]
    // private ?ProgArticle $article = null;


    // public function getArticle(): ?ProgArticle
    // {
    //     return $this->article;
    // }

    // public function setArticle(?ProgArticle $article): self
    // {
    //     $this->article = $article;
    //     return $this;
    // }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProgarticle(): ?int
    {
        return $this->progarticle;
    }

    public function setProgarticle(int $progarticle): static
    {
        $this->progarticle = $progarticle;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }
}
