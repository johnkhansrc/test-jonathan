<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandHandlerInterface;
use App\DocumentAutomation\Application\ViewModelMapper\RuleViewModelMapper;
use App\DocumentAutomation\Domain\Model\Aggregate\DocumentRuleConfiguration;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationType;

readonly class CreateSignatureConfigCommandHandler implements CommandHandlerInterface
{
    public function __construct(
        private SignatureConfigRuleRepositoryInterface $signatureConfigRepository,
    ) {
    }

    public function __invoke(CreateSignatureConfigCommand $command): void
    {
        $configuration = new DocumentRuleConfiguration(
            id: $this->signatureConfigRepository->nextSignatureConfigId(),
            type: DocumentRuleConfigurationType::SIGNATURE,
            name: $command->name,
            slug: $command->slug,
            rules: RuleViewModelMapper::listToDomain($command->rules, $this->signatureConfigRepository),
        );

        $this->signatureConfigRepository->saveSignatureConfiguration($configuration);
    }
}