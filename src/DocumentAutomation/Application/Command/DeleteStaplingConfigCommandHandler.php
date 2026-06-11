<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandHandlerInterface;
use App\DocumentAutomation\Domain\Model\Repository\StaplingConfigRuleRepositoryInterface;

readonly class DeleteStaplingConfigCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private StaplingConfigRuleRepositoryInterface $staplingConfigRepository,
    ) {
    }

    public function __invoke(DeleteStaplingConfigCommand $command): void
    {
        $this->staplingConfigRepository->deleteStaplingConfiguration($command->id);
    }
}
