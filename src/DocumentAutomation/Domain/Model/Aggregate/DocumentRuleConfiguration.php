<?php

namespace App\DocumentAutomation\Domain\Model\Aggregate;

use App\DocumentAutomation\Domain\Model\Contract\RuleConfigInterface;
use App\DocumentAutomation\Domain\Model\Entity\AutomationRule;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationName;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationSlug;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationType;

class DocumentRuleConfiguration implements RuleConfigInterface
{
    /**
     * @param list<AutomationRule> $rules
     */
    public function __construct(
        private readonly DocumentRuleConfigurationId $id,
        private readonly DocumentRuleConfigurationType $type,
        private DocumentRuleConfigurationName $name,
        private DocumentRuleConfigurationSlug $slug,
        private array $rules,
    ) {
    }

    public function id(): DocumentRuleConfigurationId
    {
        return $this->id;
    }

    public function name(): DocumentRuleConfigurationName
    {
        return $this->name;
    }

    public function rename(DocumentRuleConfigurationName $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function slug(): DocumentRuleConfigurationSlug
    {
        return $this->slug;
    }

    public function type(): DocumentRuleConfigurationType
    {
        return $this->type;
    }

    public function changeSlug(DocumentRuleConfigurationSlug $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @return list<AutomationRule>
     */
    public function rules(): array
    {
        return $this->rules;
    }
    /**
     * @param list<AutomationRule> $rules
     */
    public function syncRules(array $rules): self
    {
        $this->rules = $rules;

        return $this;
    }
}