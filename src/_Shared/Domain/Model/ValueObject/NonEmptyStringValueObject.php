<?php

namespace App\_Shared\Domain\Model\ValueObject;

readonly abstract class NonEmptyStringValueObject
{
    /**
     * @param non-empty-string $value
     */
    private function __construct(
        private string $value
    ) {
    }

    /**
     * @param non-empty-string $value
     */
    public static function fromString(string $value): static
    {
        return new static($value);
    }

    /**
     * @return non-empty-string
     */
    public function __toString(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value && get_class($this) === get_class($other);
    }
}