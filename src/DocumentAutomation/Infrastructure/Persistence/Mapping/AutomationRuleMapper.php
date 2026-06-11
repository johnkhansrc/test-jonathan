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
        $id = $rule->getId();
        if ($id === null) {
            throw new \RuntimeException('Rule ID cannot be null');
        }

        $glueOperator = $rule->getGlueOperator();
        if ($glueOperator === null) {
            throw new \RuntimeException('Glue operator cannot be null');
        }

        $comparisonOperator = $rule->getComparisonOperator();
        if ($comparisonOperator === null) {
            throw new \RuntimeException('Comparison operator cannot be null');
        }

        $value = $rule->getValue();
        if ($value === null) {
            $value = '';
        }

        return new AutomationRule(
            id: AutomationRuleId::fromInt($id),
            glueOperator: GlueOperator::from($glueOperator),
            comparisonOperator: ComparisonOperator::from($comparisonOperator),
            value: AutomationRuleValue::fromString($value),
            metadata: AutomationMetaData::from($rule->getMetadata()->value),
        );
    }
}