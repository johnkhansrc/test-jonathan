<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Repository;

use App\_Shared\Infrastructure\Persistence\Repository\DoctrineRepository;
use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationMetaData;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleValue;
use App\DocumentAutomation\Domain\Model\ValueObject\ComparisonOperator;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationType;
use App\DocumentAutomation\Domain\Model\ValueObject\GlueOperator;
use App\DocumentAutomation\Infrastructure\Persistence\Mapping\AutomationRuleMapper;
use App\DocumentAutomation\Infrastructure\Persistence\Mapping\DocumentRuleConfigurationMapper;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRule;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRuleConfig;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\MetadataEnum;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\SignatureConfig;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\SignatureRule;

/**
 * @extends DoctrineRepository<SignatureConfig>
 */
final class SignatureConfigRuleRepository extends DoctrineRepository implements SignatureConfigRuleRepositoryInterface
{
    protected function getEntityClass(): string
    {
        return SignatureConfig::class;
    }

    /**
     * @return list<DocumentRuleConfiguration>
     */
    public function listSignatureConfigurations(int $limit = 100, int $offset = 0): array
    {
        return array_map(
            fn (SignatureConfig $signatureConfig): DocumentRuleConfiguration
            => DocumentRuleConfigurationMapper::toDomain($signatureConfig, DocumentRuleConfigurationType::SIGNATURE),
            $this->findByPagination($limit, $offset),
        );
    }

    public function getSignatureConfiguration(DocumentRuleConfigurationId $id): ?DocumentRuleConfiguration
    {
        $signatureConfig = $this->find($id->toInt());

        if (!$signatureConfig instanceof SignatureConfig) {
            return null;
        }

        return DocumentRuleConfigurationMapper::toDomain($signatureConfig, DocumentRuleConfigurationType::SIGNATURE);
    }

    public function deleteSignatureConfiguration(DocumentRuleConfigurationId $id): void
    {
        $signatureConfig = $this->find($id->toInt());

        if (!$signatureConfig instanceof SignatureConfig) {
            return;
        }

        $this->remove($signatureConfig);
    }

    public function saveSignatureConfiguration(DocumentRuleConfiguration $documentRuleConfiguration): void
    {
        $signatureConfig = $this->find($documentRuleConfiguration->id()->toInt());

        if (!$signatureConfig instanceof SignatureConfig) {
            $signatureConfig = new SignatureConfig();
        }

        $signatureConfig
            ->setName((string) $documentRuleConfiguration->name())
            ->setSlug((string) $documentRuleConfiguration->slug())
        ;

        $newRuleIds = array_map(fn(AutomationRule $rule) => $rule->id()->toInt(), $documentRuleConfiguration->rules());
        
        foreach ($signatureConfig->getRules() as $existingRule) {
            if (!in_array($existingRule->getId(), $newRuleIds, true)) {
                $signatureConfig->removeRule($existingRule);
            }
        }

        foreach ($documentRuleConfiguration->rules() as $rule) {
            $ruleModel = $this->entityManager
                ->getRepository(SignatureRule::class)
                ->find($rule->id()->toInt());

            if (!$ruleModel instanceof SignatureRule) {
                $ruleModel = new SignatureRule($rule->id()->toInt());
                $signatureConfig->addRule($ruleModel);
            }

            $ruleModel
                ->setGlueOperator($rule->glueOperator()->value)
                ->setComparisonOperator($rule->comparisonOperator()->value)
                ->setValue((string) $rule->value())
                ->setMetadata(MetadataEnum::from($rule->metadata()->value))
            ;
        }

        $this->save($signatureConfig);
    }

    /**
     * @return list<AutomationRule>
     */
    public function getSignatureConfigurationRules(DocumentRuleConfigurationId $id): array
    {
        $signatureConfig = $this->find($id->toInt());

        if (!$signatureConfig instanceof SignatureConfig) {
            return [];
        }

        return array_values(
            array_map(
                fn (AbstractRule $rule): AutomationRule => AutomationRuleMapper::toDomain($rule),
                $signatureConfig->getRules()->toArray(),
            ),
        );
    }

    public function getSignatureConfigurationRule(AutomationRuleId $id): ?AutomationRule
    {
        $signatureRule = $this->entityManager->getRepository(SignatureRule::class)->find($id->toInt());

        if (!$signatureRule instanceof SignatureRule) {
            return null;
        }

        return AutomationRuleMapper::toDomain($signatureRule);
    }

    public function deleteConfigurationRule(AutomationRuleId $id): void
    {
        $signatureRule = $this->entityManager->getRepository(SignatureRule::class)->find($id->toInt());

        if (!$signatureRule instanceof SignatureRule) {
            return;
        }

        $this->entityManager->remove($signatureRule);
        $this->entityManager->flush();
    }

    public function saveConfigurationRule(AutomationRule $automationRule, DocumentRuleConfigurationId $id): void
    {
        $signatureConfig = $this->find($id->toInt());

        if (!$signatureConfig instanceof SignatureConfig) {
            return;
        }

        $signatureRule = $this->entityManager->getRepository(SignatureRule::class)->find($automationRule->id()->toInt());

        if (!$signatureRule instanceof SignatureRule) {
            $signatureRule = new SignatureRule($automationRule->id()->toInt());
            $signatureConfig->addRule($signatureRule);
        }

        $signatureRule
            ->setGlueOperator($automationRule->glueOperator()->value)
            ->setComparisonOperator($automationRule->comparisonOperator()->value)
            ->setValue((string) $automationRule->value())
            ->setMetadata(MetadataEnum::from($automationRule->metadata()->value));

        $this->entityManager->persist($signatureRule);
        $this->entityManager->flush();
    }

    public function nextAutomationRuleId(): AutomationRuleId
    {
        $maxId = $this->entityManager
            ->createQueryBuilder()
            ->select('MAX(rule.id)')
            ->from(AbstractRule::class, 'rule')
            ->getQuery()
            ->getSingleScalarResult();

        return AutomationRuleId::fromInt(((int) $maxId) + 1);
    }

    public function nextSignatureConfigId(): DocumentRuleConfigurationId
    {
        $maxId = $this->entityManager
            ->createQueryBuilder()
            ->select('MAX(rule.id)')
            ->from(AbstractRuleConfig::class, 'rule')
            ->getQuery()
            ->getSingleScalarResult();

        return DocumentRuleConfigurationId::fromInt(((int) $maxId) + 1);
    }
}