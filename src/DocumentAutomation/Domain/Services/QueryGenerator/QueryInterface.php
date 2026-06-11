<?php

namespace App\DocumentAutomation\Domain\Services\QueryGenerator;

interface QueryInterface
{
    public function getQuery(): string;
}
