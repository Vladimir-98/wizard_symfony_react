<?php

namespace App\Entity;

use App\Repository\TestOrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TestOrderRepository::class)]
class TestOrder
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?int $orderSum = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'testOrders')]
    private ?TestCategory $testCategory = null;

    /**
     * @var Collection<int, TestOrderPeople>
     */
    #[ORM\OneToMany(targetEntity: TestOrderPeople::class, mappedBy: 'orders')]
    private Collection $testOrderPeople;

    public function __construct()
    {
        $this->testOrderPeople = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getOrderSum(): ?int
    {
        return $this->orderSum;
    }

    public function setOrderSum(?int $orderSum): static
    {
        $this->orderSum = $orderSum;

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

    public function getTestCategory(): ?TestCategory
    {
        return $this->testCategory;
    }

    public function setTestCategory(?TestCategory $testCategory): static
    {
        $this->testCategory = $testCategory;

        return $this;
    }

    /**
     * @return Collection<int, TestOrderPeople>
     */
    public function getTestOrderPeople(): Collection
    {
        return $this->testOrderPeople;
    }

    public function addTestOrderPerson(TestOrderPeople $testOrderPerson): static
    {
        if (!$this->testOrderPeople->contains($testOrderPerson)) {
            $this->testOrderPeople->add($testOrderPerson);
            $testOrderPerson->setOrders($this);
        }

        return $this;
    }

    public function removeTestOrderPerson(TestOrderPeople $testOrderPerson): static
    {
        if ($this->testOrderPeople->removeElement($testOrderPerson)) {
            // set the owning side to null (unless already changed)
            if ($testOrderPerson->getOrders() === $this) {
                $testOrderPerson->setOrders(null);
            }
        }

        return $this;
    }
}
