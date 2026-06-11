<?php

namespace App\DocumentAutomation\Domain\Model\Entity;

use App\DocumentAutomation\Domain\Model\Contract\RuleInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationMetaData;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleValue;
use App\DocumentAutomation\Domain\Model\ValueObject\ComparisonOperator;
use App\DocumentAutomation\Domain\Model\ValueObject\GlueOperator;

class AutomationRule implements RuleInterface
{
    public function __construct(
        private readonly AutomationRuleId $id,
        private GlueOperator $glueOperator,
        private ComparisonOperator $comparisonOperator,
        private AutomationRuleValue $value,
        private AutomationMetaData $metadata,
    ) {
    }

    public function id(): AutomationRuleId
    {
        return $this->id;
    }

    public function glueOperator(): GlueOperator
    {
        return $this->glueOperator;
    }

    public function changeGlueOperator(GlueOperator $glueOperator): self
    {
        $this->glueOperator = $glueOperator;

        return $this;
    }

    public function comparisonOperator(): ComparisonOperator
    {
        return $this->comparisonOperator;
    }

    public function changeComparisonOperator(ComparisonOperator $comparisonOperator): self
    {
        $this->comparisonOperator = $comparisonOperator;

        return $this;
    }

    public function value(): AutomationRuleValue
    {
        return $this->value;
    }

    public function changeValue(AutomationRuleValue $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function metadata(): AutomationMetaData
    {
        return $this->metadata;
    }

    public function changeMetadata(AutomationMetaData $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }
}