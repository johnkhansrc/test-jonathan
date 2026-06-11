<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Mapping;

use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationName;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationSlug;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationType;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRule;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRuleConfig;

readonly class DocumentRuleConfigurationMapper
{
    public static function toDomain(AbstractRuleConfig $rule, DocumentRuleConfigurationType $type): DocumentRuleConfiguration
    {
        return new DocumentRuleConfiguration(
            id: DocumentRuleConfigurationId::fromInt($rule->getId()),
            type: $type,
            name: DocumentRuleConfigurationName::fromString($rule->getName()),
            slug: DocumentRuleConfigurationSlug::fromString($rule->getSlug()),
            rules: $rule->getRules()->map(
                fn (AbstractRule $rule) => AutomationRuleMapper::toDomain($rule)
            )->toArray(),
        );
    }
}