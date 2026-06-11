<?php

namespace App\DocumentAutomation\Application\Query;

use App\_Shared\Application\Query\QueryHandlerInterface;
use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Application\ViewModelMapper\RuleConfigurationViewModelMapper;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;

readonly class GetSignatureConfigurationQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private SignatureConfigRuleRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetSignatureConfigurationQuery $query): ?RuleConfigurationViewModel
    {
        return RuleConfigurationViewModelMapper::map(
            $this->repository->getSignatureConfiguration($query->id)
        );
    }
}