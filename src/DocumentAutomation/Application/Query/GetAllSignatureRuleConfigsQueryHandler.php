<?php

namespace App\DocumentAutomation\Application\Query;

use App\_Shared\Application\Query\QueryHandlerInterface;
use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Application\ViewModelMapper\RuleConfigurationViewModelMapper;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;

readonly class GetAllSignatureRuleConfigsQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private SignatureConfigRuleRepositoryInterface $repository,
    ) {
    }

    /**
     * @return list<RuleConfigurationViewModel>
     */
    public function __invoke(GetAllSignatureConfigsRuleQuery $query): array
    {
        return RuleConfigurationViewModelMapper::mapCollection($this->repository->listSignatureConfigurations());
    }
}