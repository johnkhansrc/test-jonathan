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
        $id = $rule->getId();
        if ($id === null) {
            throw new \RuntimeException('Rule config ID cannot be null');
        }

        $name = $rule->getName();
        if ($name === null) {
            throw new \RuntimeException('Rule config name cannot be null');
        }

        $slug = $rule->getSlug();
        if ($slug === null) {
            throw new \RuntimeException('Rule config slug cannot be null');
        }

        return new DocumentRuleConfiguration(
            id: DocumentRuleConfigurationId::fromInt($id),
            type: $type,
            name: DocumentRuleConfigurationName::fromString($name),
            slug: DocumentRuleConfigurationSlug::fromString($slug),
            rules: array_values($rule->getRules()->map(
                fn (AbstractRule $rule) => AutomationRuleMapper::toDomain($rule)
            )->toArray()),
        );
    }
}