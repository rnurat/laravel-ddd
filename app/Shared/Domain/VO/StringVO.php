<?php

namespace App\Shared\Domain\VO;

use App\Shared\Domain\VO\Common\VO;
use InvalidArgumentException;

class StringVO extends VO
{
    protected string $value;

    final public function __construct(string $value)
    {
        if (!static::validate($value)) {
            throw new InvalidArgumentException('Invalid string value: ' . $value);
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    protected static function validate(string $value): bool
    {
        return true;
    }
}
