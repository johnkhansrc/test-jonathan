<?php

namespace App\DocumentAutomation\Domain\Model\Repository;

use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;

interface StaplingConfigRuleRepositoryInterface extends AutomationRuleIdProvider
{
    // Stapling configurations

    /**
     * @param non-negative-int $limit
     * @param non-negative-int $offset
     *
     * @return list<DocumentRuleConfiguration>
     */
    public function listStaplingConfigurations(int $limit = 100, int $offset = 0): array;
    public function getStaplingConfiguration(DocumentRuleConfigurationId $id): ?DocumentRuleConfiguration;
    public function deleteStaplingConfiguration(DocumentRuleConfigurationId $id): void;
    public function saveStaplingConfiguration(DocumentRuleConfiguration $documentRuleConfiguration): void;
    public function nextStaplingConfigId(): DocumentRuleConfigurationId;

    // Stapling rules

    /**
     * @return list<AutomationRule>
     */
    public function getStaplingConfigurationRules(DocumentRuleConfigurationId $id): array;
    public function getStaplingConfigurationRule(AutomationRuleId $id): ?AutomationRule;
    public function deleteConfigurationRule(AutomationRuleId $id): void;
    public function saveConfigurationRule(AutomationRule $automationRule, DocumentRuleConfigurationId $id): void;
}