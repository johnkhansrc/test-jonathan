<?php

namespace App\RuleEngine;

use App\Enum\MetadataEnum;

interface RuleInterface
{
    /**
     * @return non-empty-string|null
     */
    public function getGlueOperator(): ?string;

    /**
     * @return non-empty-string|null
     */
    public function getComparisonOperator(): ?string;

    /**
     * @return non-empty-string|null
     */
    public function getValue(): ?string;

    public function getMetadata(): MetadataEnum;
}
