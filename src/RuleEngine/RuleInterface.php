<?php

namespace App\RuleEngine;

use App\Enum\MetadataEnum;

interface RuleInterface
{
    public function getGlueOperator(): ?string;

    public function getComparisonOperator(): ?string;

    public function getValue(): ?string;

    public function getMetadata(): MetadataEnum;
}
