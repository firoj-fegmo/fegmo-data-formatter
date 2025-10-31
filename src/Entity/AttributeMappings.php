<?php

namespace App\Entity;

use App\Repository\AttributeMappingsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AttributeMappingsRepository::class)]
class AttributeMappings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $category = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $externalAttribute = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $internalAttribute = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getExternalAttribute(): ?string
    {
        return $this->externalAttribute;
    }

    public function setExternalAttribute(string $externalAttribute): static
    {
        $this->externalAttribute = $externalAttribute;

        return $this;
    }

    public function getInternalAttribute(): ?string
    {
        return $this->internalAttribute;
    }

    public function setInternalAttribute(string $internalAttribute): static
    {
        $this->internalAttribute = $internalAttribute;

        return $this;
    }
}
