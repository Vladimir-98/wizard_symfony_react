<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\Common\Collections\Collection;
use App\Repository\WizardConditionRepository;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity(repositoryClass: WizardConditionRepository::class)]
class WizardCondition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'wizardConditions')]
    private ?Wizard $wizard = null;

    #[ORM\ManyToOne(inversedBy: 'children')]
    #[JoinColumn(onDelete: "CASCADE")]
    private ?WizardCOndition $parent = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(
        targetEntity: self::class,
        mappedBy: 'parent',
        cascade: ["persist", "remove"],
        orphanRemoval: true
        )
    ]
    private Collection $children;

    #[ORM\ManyToOne(inversedBy: 'wizardConditions')]
    private ?EntityField $entityField = null;

    #[ORM\ManyToOne]
    private ?EntityFieldSetting $logic = null;

    #[ORM\ManyToOne]
    private ?EntityFieldSetting $operator = null;

    #[ORM\ManyToOne]
    private ?EntityFieldSetting $type = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $value = null;

    public function __construct()
    {
        $this->children = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWizard(): ?Wizard
    {
        return $this->wizard;
    }

    public function setWizard(?Wizard $wizard): static
    {
        $this->wizard = $wizard;

        return $this;
    }

    public function getParent(): ?WizardCOndition
    {
        return $this->parent;
    }

    public function setParent(?WizardCOndition $parent): static
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function addChild(self $child): static
    {
        if (!$this->children->contains($child)) {
            $this->children->add($child);
            $child->setParent($this);
        }

        return $this;
    }

    public function removeChild(self $child): static
    {
        if ($this->children->removeElement($child)) {
            // set the owning side to null (unless already changed)
            if ($child->getParent() === $this) {
                $child->setParent(null);
            }
        }

        return $this;
    }

    public function getEntityField(): ?EntityField
    {
        return $this->entityField;
    }

    public function setEntityField(?EntityField $entityField): static
    {
        $this->entityField = $entityField;

        return $this;
    }

    public function getLogic(): ?EntityFieldSetting
    {
        return $this->logic;
    }

    public function setLogic(?EntityFieldSetting $logic): static
    {
        $this->logic = $logic;

        return $this;
    }

    public function getOperator(): ?EntityFieldSetting
    {
        return $this->operator;
    }

    public function setOperator(?EntityFieldSetting $operator): static
    {
        $this->operator = $operator;

        return $this;
    }

    public function getType(): ?EntityFieldSetting
    {
        return $this->type;
    }

    public function setType(?EntityFieldSetting $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): static
    {
        $this->value = $value;

        return $this;
    }
}
