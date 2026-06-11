<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandHandlerInterface;
use App\DocumentAutomation\Application\ViewModelMapper\RuleViewModelMapper;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;

readonly class EditSignatureConfigCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private SignatureConfigRuleRepositoryInterface $signatureConfigRepository,
    ) {
    }

    public function __invoke(EditSignatureConfigCommand $command): void
    {
        $configuration = $this->signatureConfigRepository->getSignatureConfiguration($command->id);
        
        if (null === $configuration) {
            throw new \RuntimeException(sprintf('Signature configuration with ID %s not found', $command->id->toInt()));
        }
        
        $configuration->rename($command->name);
        $configuration->changeSlug($command->slug);
        
        $rules = RuleViewModelMapper::listToDomain($command->rules, $this->signatureConfigRepository);
        $configuration->syncRules($rules);
        
        $this->signatureConfigRepository->saveSignatureConfiguration($configuration);
    }
}
