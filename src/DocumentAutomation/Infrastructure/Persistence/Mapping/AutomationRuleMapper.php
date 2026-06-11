<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Mapping;

use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationMetaData;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleValue;
use App\DocumentAutomation\Domain\Model\ValueObject\ComparisonOperator;
use App\DocumentAutomation\Domain\Model\ValueObject\GlueOperator;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRule;

readonly class AutomationRuleMapper
{
    public static function toDomain(AbstractRule $rule): AutomationRule
    {
        return new AutomationRule(
            id: AutomationRuleId::fromInt($rule->getId()),
            glueOperator: GlueOperator::from($rule->getGlueOperator()),
            comparisonOperator: ComparisonOperator::from($rule->getComparisonOperator()),
            value: AutomationRuleValue::fromString($rule->getValue()),
            metadata: AutomationMetaData::from($rule->getMetadata()->value),
        );
    }
}