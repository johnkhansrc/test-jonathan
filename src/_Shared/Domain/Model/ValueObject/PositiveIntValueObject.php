<?php

namespace App\_Shared\Domain\Model\ValueObject;

readonly abstract class PositiveIntValueObject
{
    /**
     * @param positive-int $value
     */
    private function __construct(
        private int $value,
    ) {
    }

    /**
     * @param int $value
     */
    public static function fromInt(int $value): static
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException('Value must be positive');
        }
        /** @var positive-int $value */
        return new static($value); // @phpstan-ignore-line
    }

    /**
     * @return positive-int
     */
    public function toInt(): int
    {
        return $this->value;
    }

    /**
     * @return non-empty-string
     */
    public function __toString(): string
    {
        return (string) $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value && get_class($this) === get_class($other);
    }
}