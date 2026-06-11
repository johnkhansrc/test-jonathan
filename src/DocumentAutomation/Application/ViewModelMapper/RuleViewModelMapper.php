<?php

namespace App\DocumentAutomation\Application\ViewModelMapper;

use App\DocumentAutomation\Application\ViewModel\RuleViewModel;
use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\Repository\AutomationRuleIdProvider;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationMetaData;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleValue;
use App\DocumentAutomation\Domain\Model\ValueObject\ComparisonOperator;
use App\DocumentAutomation\Domain\Model\ValueObject\GlueOperator;

readonly class RuleViewModelMapper
{
    public static function map(?AutomationRule $rule): ?RuleViewModel
    {
        if ($rule === null) {
            return null;
        }

        return new RuleViewModel(
            glueOperator: $rule->glueOperator()->value,
            metadata: $rule->metadata()->value,
            comparisonOperator: $rule->comparisonOperator()->value,
            value: $rule->value(),
            id: $rule->id(),
//            optional: $rule->optional(),
        );
    }

    /**
     * @param list<AutomationRule> $rules
     *
     * @return list<RuleViewModel>
     */
    public static function mapCollection(array $rules): array
    {
        return array_map(fn(AutomationRule $rule) => self::map($rule), $rules);
    }

    public static function toDomain(
        RuleViewModel $ruleViewModel,
        AutomationRuleIdProvider $automationRuleIdProvider
    ): AutomationRule {
        $id = $ruleViewModel->id !== null
            ? AutomationRuleId::fromInt((int) $ruleViewModel->id)
            : $automationRuleIdProvider->nextAutomationRuleId();

        return new AutomationRule(
            id: $id,
            glueOperator: GlueOperator::from($ruleViewModel->glueOperator),
            comparisonOperator: ComparisonOperator::from($ruleViewModel->comparisonOperator),
            value: AutomationRuleValue::fromString($ruleViewModel->value),
            metadata: AutomationMetaData::from($ruleViewModel->metadata),
        );
    }

    /**
     * @param list<RuleViewModel> $viewModels
     *
     * @return list<AutomationRule>
     */
    public static function listToDomain(array $viewModels, AutomationRuleIdProvider $automationRuleIdProvider): array
    {
        return array_map(
            fn(RuleViewModel $viewModel) => self::toDomain($viewModel, $automationRuleIdProvider),
            $viewModels
        );
    }
}