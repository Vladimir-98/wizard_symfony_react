<?php

namespace App\API\Wizard;

use App\Helper\Contracts\ApiRequestArgumentInterface;
use Symfony\Component\Validator\Constraints as Assert;

class Wizard implements ApiRequestArgumentInterface
{
    private mixed $id;

    #[Assert\NotBlank]
    private ?string $name = null;

    private ?string $description = null;

    #[Assert\NotBlank]
    private ?string $entity = null;

    /**
     * @return mixed
     */
    public function getId(): mixed
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     * @return $this
     */
    public function setId(mixed $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     * @return $this
     */
    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|null $description
     * @return $this
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getEntity(): ?string
    {
        return $this->entity;
    }

    /**
     * @param string|null $entity
     * @return $this
     */
    public function setEntity(?string $entity): self
    {
        $this->entity = $entity;
        return $this;
    }
}
