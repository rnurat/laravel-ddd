<?php

namespace App\Mail\Domain\Contracts;

interface Mailable
{
    public function to(): string;

    public function subject(): string;

    public function body(): string;
}
