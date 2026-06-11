<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandInterface;
use App\DocumentAutomation\Application\ViewModel\RuleViewModel;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationName;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationSlug;

readonly class CreateSignatureConfigCommand implements CommandInterface
{
    public DocumentRuleConfigurationName $name;
    public DocumentRuleConfigurationSlug $slug;
    /**
     * @param list<RuleViewModel> $rules
     */
    public function __construct(
        string $name,
        string $slug,
        public array $rules = [],
    ) {
        $this->name = DocumentRuleConfigurationName::fromString($name);
        $this->slug = DocumentRuleConfigurationSlug::fromString($slug);
    }
}