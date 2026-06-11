<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandHandlerInterface;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;

readonly class DeleteSignatureConfigCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private SignatureConfigRuleRepositoryInterface $signatureConfigRepository,
    ) {
    }

    public function __invoke(DeleteSignatureConfigCommand $command): void
    {
        $this->signatureConfigRepository->deleteSignatureConfiguration($command->id);
    }
}
