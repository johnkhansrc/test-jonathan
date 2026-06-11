<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Repository;

use App\_Shared\Infrastructure\Persistence\Repository\DoctrineRepository;
use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\Repository\StaplingConfigRuleRepositoryInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationType;
use App\DocumentAutomation\Infrastructure\Persistence\Mapping\AutomationRuleMapper;
use App\DocumentAutomation\Infrastructure\Persistence\Mapping\DocumentRuleConfigurationMapper;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRule;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\AbstractRuleConfig;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\MetadataEnum;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\SignatureRule;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\StaplingConfig;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\StaplingRule;

/**
 * @extends DoctrineRepository<StaplingConfig>
 */
final class StaplingConfigRuleRepository extends DoctrineRepository implements StaplingConfigRuleRepositoryInterface
{
    protected function getEntityClass(): string
    {
        return StaplingConfig::class;
    }

    /**
     * @return list<DocumentRuleConfiguration>
     */
    public function listStaplingConfigurations(int $limit = 100, int $offset = 0): array
    {
        return array_map(
            fn (StaplingConfig $staplingConfig): DocumentRuleConfiguration
            => DocumentRuleConfigurationMapper::toDomain($staplingConfig, DocumentRuleConfigurationType::STAPLING),
            $this->findByPagination($limit, $offset),
        );
    }

    public function getStaplingConfiguration(DocumentRuleConfigurationId $id): ?DocumentRuleConfiguration
    {
        $staplingConfig = $this->find($id->toInt());

        if (!$staplingConfig instanceof StaplingConfig) {
            return null;
        }

        return DocumentRuleConfigurationMapper::toDomain($staplingConfig, DocumentRuleConfigurationType::STAPLING);
    }

    public function deleteStaplingConfiguration(DocumentRuleConfigurationId $id): void
    {
        $staplingConfig = $this->find($id->toInt());

        if (!$staplingConfig instanceof StaplingConfig) {
            return;
        }

        $this->remove($staplingConfig);
    }

    public function saveStaplingConfiguration(DocumentRuleConfiguration $documentRuleConfiguration): void
    {
        $staplingConfig = $this->find($documentRuleConfiguration->id()->toInt());

        if (!$staplingConfig instanceof StaplingConfig) {
            $staplingConfig = new StaplingConfig();
        }

        $staplingConfig
            ->setName((string) $documentRuleConfiguration->name())
            ->setSlug((string) $documentRuleConfiguration->slug());

        foreach ($documentRuleConfiguration->rules() as $rule) {
            $ruleModel = new StaplingRule($rule->id()->toInt());
            $ruleModel
                ->setGlueOperator($rule->glueOperator()->value)
                ->setComparisonOperator($rule->comparisonOperator()->value)
                ->setValue((string) $rule->value())
                ->setMetadata(MetadataEnum::from($rule->metadata()->value))
            ;

            $staplingConfig->addRule($ruleModel);
        }

        $this->save($staplingConfig);
    }

    /**
     * @return list<AutomationRule>
     */
    public function getStaplingConfigurationRules(DocumentRuleConfigurationId $id): array
    {
        $staplingConfig = $this->find($id->toInt());

        if (!$staplingConfig instanceof StaplingConfig) {
            return [];
        }

        return array_values(
            array_map(
                fn (AbstractRule $rule): AutomationRule => AutomationRuleMapper::toDomain($rule),
                $staplingConfig->getRules()->toArray(),
            ),
        );
    }

    public function getStaplingConfigurationRule(AutomationRuleId $id): ?AutomationRule
    {
        $staplingRule = $this->entityManager->getRepository(StaplingRule::class)->find($id->toInt());

        if (!$staplingRule instanceof StaplingRule) {
            return null;
        }

        return AutomationRuleMapper::toDomain($staplingRule);
    }

    public function deleteConfigurationRule(AutomationRuleId $id): void
    {
        $staplingRule = $this->entityManager->getRepository(StaplingRule::class)->find($id->toInt());

        if (!$staplingRule instanceof StaplingRule) {
            return;
        }

        $this->entityManager->remove($staplingRule);
        $this->entityManager->flush();
    }

    public function saveConfigurationRule(AutomationRule $automationRule, DocumentRuleConfigurationId $id): void
    {
        $staplingConfig = $this->find($id->toInt());

        if (!$staplingConfig instanceof StaplingConfig) {
            return;
        }

        $staplingRule = $this->entityManager->getRepository(StaplingRule::class)->find($automationRule->id()->toInt());

        if (!$staplingRule instanceof StaplingRule) {
            $staplingRule = new StaplingRule($automationRule->id()->toInt());
            $staplingConfig->addRule($staplingRule);
        }

        $staplingRule
            ->setGlueOperator($automationRule->glueOperator()->value)
            ->setComparisonOperator($automationRule->comparisonOperator()->value)
            ->setValue((string) $automationRule->value())
            ->setMetadata(MetadataEnum::from($automationRule->metadata()->value));

        $this->entityManager->persist($staplingRule);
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

    public function nextStaplingConfigId(): DocumentRuleConfigurationId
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