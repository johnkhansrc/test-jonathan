<?php

namespace App\DocumentAutomation\Domain\Model\Repository;

use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;

interface SignatureConfigRuleRepositoryInterface extends AutomationRuleIdProvider
{
    // Signature configurations

    /**
     * @param non-negative-int $limit
     * @param non-negative-int $offset
     *
     * @return list<DocumentRuleConfiguration>
     */
    public function listSignatureConfigurations(int $limit = 100, int $offset = 0): array;
    public function getSignatureConfiguration(DocumentRuleConfigurationId $id): ?DocumentRuleConfiguration;
    public function deleteSignatureConfiguration(DocumentRuleConfigurationId $id): void;
    public function saveSignatureConfiguration(DocumentRuleConfiguration $documentRuleConfiguration): void;
    public function nextSignatureConfigId(): DocumentRuleConfigurationId;

    // Signature rules

    /**
     * @return list<AutomationRule>
     */
    public function getSignatureConfigurationRules(DocumentRuleConfigurationId $id): array;
    public function getSignatureConfigurationRule(AutomationRuleId $id): ?AutomationRule;
    public function deleteConfigurationRule(AutomationRuleId $id): void;
    public function saveConfigurationRule(AutomationRule $automationRule, DocumentRuleConfigurationId $id): void;
}