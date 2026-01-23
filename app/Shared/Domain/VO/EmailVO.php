<?php

namespace App\Shared\Domain\VO;

class EmailVO extends StringVO
{
    protected static function validate(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }
}
