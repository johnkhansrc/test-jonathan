<?php

namespace App\DocumentAutomation\Application\ViewModelMapper;

use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;

readonly class RuleConfigurationViewModelMapper
{
    public static function map(?DocumentRuleConfiguration $documentRuleConfiguration): ?RuleConfigurationViewModel
    {
        if ($documentRuleConfiguration === null) {
            return null;
        }

        return new RuleConfigurationViewModel(
            id: $documentRuleConfiguration->id(),
            name: $documentRuleConfiguration->name(),
            slug: $documentRuleConfiguration->slug(),
            rules: RuleViewModelMapper::mapCollection($documentRuleConfiguration->rules())
        );
    }

    /**
     * @param list<DocumentRuleConfiguration> $documentRuleConfigurations
     *
     * @return list<RuleConfigurationViewModel>
     */
    public static function mapCollection(array $documentRuleConfigurations): array
    {
        return array_map(
            fn(DocumentRuleConfiguration $documentRuleConfiguration)
            => self::map($documentRuleConfiguration), $documentRuleConfigurations)
        ;
    }
}