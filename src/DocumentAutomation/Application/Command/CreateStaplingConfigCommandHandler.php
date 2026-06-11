<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandHandlerInterface;
use App\DocumentAutomation\Application\ViewModelMapper\RuleViewModelMapper;
use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\Repository\StaplingConfigRuleRepositoryInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationType;

readonly class CreateStaplingConfigCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private StaplingConfigRuleRepositoryInterface $staplingConfigRepository,
    ) {
    }

    public function __invoke(CreateStaplingConfigCommand $command): void
    {
        $configuration = new DocumentRuleConfiguration(
            id: $this->staplingConfigRepository->nextStaplingConfigId(),
            type: DocumentRuleConfigurationType::STAPLING,
            name: $command->name,
            slug: $command->slug,
            rules: RuleViewModelMapper::listToDomain($command->rules, $this->staplingConfigRepository),
        );
        
        $this->staplingConfigRepository->saveStaplingConfiguration($configuration);
    }
}
