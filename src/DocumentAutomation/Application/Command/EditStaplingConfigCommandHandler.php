<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandHandlerInterface;
use App\DocumentAutomation\Domain\Model\Repository\StaplingConfigRuleRepositoryInterface;

readonly class EditStaplingConfigCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private StaplingConfigRuleRepositoryInterface $staplingConfigRepository,
    ) {
    }

    public function __invoke(EditStaplingConfigCommand $command): void
    {
        $configuration = $this->staplingConfigRepository->getStaplingConfiguration($command->id);
        
        if (null === $configuration) {
            throw new \RuntimeException(sprintf('Stapling configuration with ID %s not found', $command->id->toInt()));
        }
        
        $configuration->rename($command->name);
        $configuration->changeSlug($command->slug);
        
        $this->staplingConfigRepository->saveStaplingConfiguration($configuration);
    }
}
