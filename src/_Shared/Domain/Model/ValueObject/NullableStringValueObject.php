<?php

namespace App\_Shared\Domain\Model\ValueObject;

readonly abstract class NullableStringValueObject
{
    private function __construct(
        private ?string $value
    ) {
    }

    public static function fromValue(?string $value): static
    {
        return new static($value); // @phpstan-ignore-line
    }

    public function toValue(): ?string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value ?? 'NULL';
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value && get_class($this) === get_class($other);
    }
}