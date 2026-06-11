<?php

namespace App\DocumentAutomation\Domain\Model\Contract;

use App\DocumentAutomation\Domain\Model\ValueObject\AutomationMetaData;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleValue;
use App\DocumentAutomation\Domain\Model\ValueObject\ComparisonOperator;
use App\DocumentAutomation\Domain\Model\ValueObject\GlueOperator;

interface RuleInterface
{
    public function glueOperator(): ?GlueOperator;

    public function comparisonOperator(): ?ComparisonOperator;

    public function value(): ?AutomationRuleValue;

    public function metadata(): AutomationMetaData;
}
