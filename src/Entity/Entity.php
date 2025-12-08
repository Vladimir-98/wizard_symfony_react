<?php

namespace App\Entity;

use App\Repository\EntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntityRepository::class)]
class Entity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $namespace = null;

    #[ORM\Column]
    private ?bool $isWizard = false;

    /**
     * @var Collection<int, EntityField>
     */
    #[ORM\OneToMany(targetEntity: EntityField::class, mappedBy: 'entity')]
    private Collection $fields;

    public function __construct()
    {
        $this->fields = new ArrayCollection();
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

    public function getNamespace(): ?string
    {
        return $this->namespace;
    }

    public function setNamespace(string $namespace): static
    {
        $this->namespace = $namespace;

        return $this;
    }

    public function isWizard(): ?bool
    {
        return $this->isWizard;
    }

    public function setIsWizard(bool $isWizard): static
    {
        $this->isWizard = $isWizard;

        return $this;
    }

    /**
     * @return Collection<int, EntityField>
     */
    public function getFields(): Collection
    {
        return $this->fields;
    }

    /**
     * @param bool $exists
     * @return Collection|EntityField[]
     */
    public function getFieldsTargetEntity(bool $exists = true): Collection
    {
        return $exists
            ? $this->fields->filter(fn($f) => $f->getTargetEntity())
            : $this->fields->filter(fn($f) => is_null($f->getTargetEntity()));
    }

    /**
     * @return array
     */
    public function getFieldsTargetEntityNamespaces(): array
    {
        return $this->getFieldsTargetEntity()
            ->map(fn($f) => $f->getTargetEntity())
            ->toArray();
    }

    public function addField(EntityField $field): static
    {
        if (!$this->fields->contains($field)) {
            $this->fields->add($field);
            $field->setEntity($this);
        }

        return $this;
    }

    public function removeField(EntityField $field): static
    {
        if ($this->fields->removeElement($field)) {
            // set the owning side to null (unless already changed)
            if ($field->getEntity() === $this) {
                $field->setEntity(null);
            }
        }

        return $this;
    }

}
