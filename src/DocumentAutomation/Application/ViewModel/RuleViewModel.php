<?php

namespace App\DocumentAutomation\Application\ViewModel;

readonly class RuleViewModel
{
    public function __construct(
        public string $glueOperator,
        public string $metadata,
        public string $comparisonOperator,
        public string $value,
        public bool $optional = false,
        public ?string $id = null,
    ) {
    }
}