<?php

namespace App\Entity;

use App\Repository\TestCategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TestCategoryRepository::class)]
class TestCategory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, TestOrder>
     */
    #[ORM\OneToMany(targetEntity: TestOrder::class, mappedBy: 'testCategory')]
    private Collection $testOrders;

    public function __construct()
    {
        $this->testOrders = new ArrayCollection();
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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, TestOrder>
     */
    public function getTestOrders(): Collection
    {
        return $this->testOrders;
    }

    public function addTestOrder(TestOrder $testOrder): static
    {
        if (!$this->testOrders->contains($testOrder)) {
            $this->testOrders->add($testOrder);
            $testOrder->setTestCategory($this);
        }

        return $this;
    }

    public function removeTestOrder(TestOrder $testOrder): static
    {
        if ($this->testOrders->removeElement($testOrder)) {
            // set the owning side to null (unless already changed)
            if ($testOrder->getTestCategory() === $this) {
                $testOrder->setTestCategory(null);
            }
        }

        return $this;
    }
}
