<?php

namespace App\Entity;

use App\Repository\WizardRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WizardRepository::class)]
class Wizard
{
    const CHART_PIE = 'pie';
    const CHART_BAR = 'bar';
    const CHART_FUNNEL = 'funnel';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne]
    private ?Entity $entity = null;

    /**
     * @var Collection<int, WizardCondition>
     */
    #[ORM\OneToMany(
        targetEntity: WizardCondition::class,
        mappedBy: 'wizard',
        orphanRemoval:true,
        cascade: ["persist", "remove"]
        )
    ]
    private Collection $wizardConditions;

    #[ORM\Column(
        length: 255,
        options: ["default" => "pie"]
        )
    ]
    private ?string $chart = null;

    public function __construct()
    {
        $this->chart = self::CHART_PIE;
        $this->createdAt = new DateTimeImmutable();
        $this->wizardConditions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getEntity(): ?Entity
    {
        return $this->entity;
    }

    public function setEntity(?Entity $entity): static
    {
        $this->entity = $entity;

        return $this;
    }

    /**
     * @param bool $exists
     * @return Collection
     */
    public function getWizardConditionsParent(bool $exists = true): Collection
    {
        return $exists
            ? $this->wizardConditions->filter(fn($c) => $c->getParent())
            : $this->wizardConditions->filter(fn($c) => is_null($c->getParent()));
    }

    /**
     * @return Collection<int, WizardCondition>
     */
    public function getWizardConditions(): Collection
    {
        return $this->wizardConditions;
    }

    public function addWizardCondition(WizardCondition $wizardCondition): static
    {
        if (!$this->wizardConditions->contains($wizardCondition)) {
            $this->wizardConditions->add($wizardCondition);
            $wizardCondition->setWizard($this);
        }

        return $this;
    }

    public function removeWizardCondition(WizardCondition $wizardCondition): static
    {
        if ($this->wizardConditions->removeElement($wizardCondition)) {
            // set the owning side to null (unless already changed)
            if ($wizardCondition->getWizard() === $this) {
                $wizardCondition->setWizard(null);
            }
        }

        return $this;
    }

    public function getChart(): ?string
    {
        return $this->chart;
    }

    public function setChart(string $chart): static
    {
        $this->chart = $chart;

        return $this;
    }
}
