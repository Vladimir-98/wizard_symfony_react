<?php


namespace App\API\Wizard;

use App\Helper\Contracts\ApiRequestArgumentInterface;
use Symfony\Component\Validator\Constraints as Assert;

class Chart implements ApiRequestArgumentInterface
{
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    private ?string $type = null;

    private array $data = [];

    private bool $isPercent = false;

    #[Assert\NotBlank]
    private ?int $wizard = null;

    private ?string $title = null;

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string|null $type
     * @return $this
     */
    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @param array $data
     * @return $this
     */
    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    /**
     * @return bool
     */
    public function isPercent(): bool
    {
        return $this->isPercent;
    }

    /**
     * @param bool $isPercent
     * @return $this
     */
    public function setIsPercent(bool $isPercent): self
    {
        $this->isPercent = $isPercent;
        return $this;
    }

    /**
     * @return int|null
     */
    public function getWizard(): ?int
    {
        return $this->wizard;
    }

    /**
     * @param int|null $wizard
     * @return $this
     */
    public function setWizard(?int $wizard): self
    {
        $this->wizard = $wizard;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string|null $title
     * @return $this
     */
    public function setTitle(?string $title): self
    {
        $this->title = $title;
        return $this;
    }
}
