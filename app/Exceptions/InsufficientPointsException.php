<?php

namespace App\Exceptions;

use DomainException;

class InsufficientPointsException extends DomainException
{
    public function __construct(private int $needed, private int $available)
    {
        parent::__construct("Poin tidak cukup. Dibutuhkan {$needed}, tersedia {$available}.");
    }

    public function getNeeded(): int
    {
        return $this->needed;
    }

    public function getAvailable(): int
    {
        return $this->available;
    }
}