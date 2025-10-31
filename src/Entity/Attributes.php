<?php

namespace App\Entity;

use App\Repository\AttributesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AttributesRepository::class)]
class Attributes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $code = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $defaultMetricUnit = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $attributeGroupCode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $localizable = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $scopable = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metricFamily = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getDefaultMetricUnit(): ?string
    {
        return $this->defaultMetricUnit;
    }

    public function setDefaultMetricUnit(?string $defaultMetricUnit): static
    {
        $this->defaultMetricUnit = $defaultMetricUnit;

        return $this;
    }

    public function getAttributeGroupCode(): ?string
    {
        return $this->attributeGroupCode;
    }

    public function setAttributeGroupCode(string $attributeGroupCode): static
    {
        $this->attributeGroupCode = $attributeGroupCode;

        return $this;
    }
    public function getLocalizable(): ?string
    {
        return $this->localizable;
    }

    public function setLocalizable(?string $localizable): static
    {
        $this->localizable = $localizable;
        return $this;
    }

    public function getScopable(): ?string
    {
        return $this->scopable;
    }

    public function setScopable(?string $scopable): static
    {
        $this->scopable = $scopable;
        return $this;
    }  

    public function getMetricFamily(): ?string
    {
        return $this->metricFamily;
    }

    public function setMetricFamily(?string $metricFamily): static
    {
        $this->metricFamily = $metricFamily;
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
}
