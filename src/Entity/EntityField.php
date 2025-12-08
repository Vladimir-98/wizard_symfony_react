<?php

namespace App\Entity;

use App\Repository\EntityFieldRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;

#[ORM\Entity(repositoryClass: EntityFieldRepository::class)]
class EntityField
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'fields')]
    #[JoinColumn(nullable: false)]
    private ?Entity $entity = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fieldName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $columnName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $labelEn = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $labelRu = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $targetEntity = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $setter = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $getter = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adder = null;

    #[ORM\Column]
    private ?bool $isRemoved = false;

    /**
     * @var Collection<int, WizardCondition>
     */
    #[ORM\OneToMany(targetEntity: WizardCondition::class, mappedBy: 'entityField')]
    private Collection $wizardConditions;

    #[ORM\Column]
    private ?bool $hasIs = false;

    public function __construct()
    {
        $this->wizardConditions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getFieldName(): ?string
    {
        return $this->fieldName;
    }

    public function setFieldName(?string $fieldName): static
    {
        $this->fieldName = $fieldName;

        return $this;
    }

    public function getColumnName(): ?string
    {
        return $this->columnName;
    }

    public function setColumnName(?string $columnName): static
    {
        $this->columnName = $columnName;

        return $this;
    }

    public function getLabelEn(): ?string
    {
        return $this->labelEn;
    }

    public function setLabelEn(?string $labelEn): static
    {
        $this->labelEn = $labelEn;

        return $this;
    }

    public function getLabelRu(): ?string
    {
        return $this->labelRu;
    }

    public function setLabelRu(?string $labelRu): static
    {
        $this->labelRu = $labelRu;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getTargetEntity(): ?string
    {
        return $this->targetEntity;
    }

    public function setTargetEntity(?string $targetEntity): static
    {
        $this->targetEntity = $targetEntity;

        return $this;
    }

    public function getSetter(): ?string
    {
        return $this->setter;
    }

    public function setSetter(?string $setter): static
    {
        $this->setter = $setter;

        return $this;
    }

    public function getGetter(): ?string
    {
        return $this->getter;
    }

    public function setGetter(?string $getter): static
    {
        $this->getter = $getter;

        return $this;
    }

    public function getAdder(): ?string
    {
        return $this->adder;
    }

    public function setAdder(?string $adder): static
    {
        $this->adder = $adder;

        return $this;
    }

    public function isRemoved(): ?bool
    {
        return $this->isRemoved;
    }

    public function setIsRemoved(bool $isRemoved): static
    {
        $this->isRemoved = $isRemoved;

        return $this;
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
            $wizardCondition->setEntityField($this);
        }

        return $this;
    }

    public function removeWizardCondition(WizardCondition $wizardCondition): static
    {
        if ($this->wizardConditions->removeElement($wizardCondition)) {
            // set the owning side to null (unless already changed)
            if ($wizardCondition->getEntityField() === $this) {
                $wizardCondition->setEntityField(null);
            }
        }

        return $this;
    }

    public function hasIs(): ?bool
    {
        return $this->hasIs;
    }

    public function setHasIs(bool $hasIs): static
    {
        $this->hasIs = $hasIs;

        return $this;
    }
}
