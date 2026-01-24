<?php

namespace App\Shared\Domain\VO;

use App\Shared\Domain\Contracts\ValueObject;
use InvalidArgumentException;

class EmailVO implements ValueObject
{
    private string $value;

    public function __construct(string $value)
    {
        if (false === filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid argument: value is not a valid email address');
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
