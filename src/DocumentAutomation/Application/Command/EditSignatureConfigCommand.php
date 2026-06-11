<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandInterface;
use App\DocumentAutomation\Application\ViewModel\RuleViewModel;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationName;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationSlug;

readonly class EditSignatureConfigCommand implements CommandInterface
{
    public DocumentRuleConfigurationId $id;
    public DocumentRuleConfigurationName $name;
    public DocumentRuleConfigurationSlug $slug;

    /**
     * @param numeric-string $id
     * @param list<RuleViewModel> $rules
     */
    public function __construct(
        string $id,
        string $name,
        string $slug,
        public array $rules = [],
    ) {
        $this->id = DocumentRuleConfigurationId::fromInt((int) $id);
        $this->name = DocumentRuleConfigurationName::fromString($name);
        $this->slug = DocumentRuleConfigurationSlug::fromString($slug);
    }
}