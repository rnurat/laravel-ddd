<?php

namespace App\Shared\Domain\VO\Common;

abstract class VO
{
    abstract public function value(): mixed;

    public function equals(VO $other): bool
    {
        return get_class($this) === get_class($other)
            && $this->value() === $other->value();
    }

    public function __toString(): string
    {
        return (string)$this->value();
    }
}
