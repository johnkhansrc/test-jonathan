<?php

namespace App\DocumentAutomation\Presentation\Input;

use App\DocumentAutomation\Infrastructure\Persistence\Schemat\MetadataEnum;

class SignatureRuleDTO extends RuleDTO
{
    public function __construct(
        ?string $glueOperator = null,
        ?MetadataEnum $metadata = null,
        ?string $comparisonOperator = null,
        ?string $value = null,
        public bool $optional = false,
        ?string $id = null,
    ) {
        parent::__construct(
            glueOperator: $glueOperator,
            metadata: $metadata,
            comparisonOperator: $comparisonOperator,
            value: $value,
            id: $id,
        );
    }
}
