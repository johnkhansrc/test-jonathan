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
     * @param string $value
     */
    public static function fromString(string $value): static
    {
        if (empty($value)) {
            throw new \InvalidArgumentException('Value cannot be empty');
        }
        /** @var non-empty-string $value */
        return new static($value); // @phpstan-ignore-line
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