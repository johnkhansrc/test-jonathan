<?php

namespace App\DocumentAutomation\Presentation\Input;

use App\DocumentAutomation\Infrastructure\Persistence\Schemat\MetadataEnum;

class RuleDTO
{
    public function __construct(
        public ?string $glueOperator = null,
        public ?MetadataEnum $metadata = null,
        public ?string $comparisonOperator = null,
        public ?string $value = null,
        public ?string $id = null,
    ) {
    }
}
