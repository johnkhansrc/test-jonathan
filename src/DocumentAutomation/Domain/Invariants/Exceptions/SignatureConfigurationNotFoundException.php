<?php

namespace App\DocumentAutomation\Domain\Invariants\Exceptions;

final class SignatureConfigurationNotFoundException extends \Exception
{
    const MESSAGE = 'Signature configuration not found.';

    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}