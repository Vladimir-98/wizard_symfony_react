<?php

namespace App\Entity;

use App\Repository\TestOrderPeopleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TestOrderPeopleRepository::class)]
class TestOrderPeople
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?int $peopleSum = null;

    #[ORM\ManyToOne(inversedBy: 'testOrderPeople')]
    private ?TestOrder $orders = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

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

    public function getPeopleSum(): ?int
    {
        return $this->peopleSum;
    }

    public function setPeopleSum(?int $peopleSum): static
    {
        $this->peopleSum = $peopleSum;

        return $this;
    }

    public function getOrders(): ?TestOrder
    {
        return $this->orders;
    }

    public function setOrders(?TestOrder $orders): static
    {
        $this->orders = $orders;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

}
