<?php

namespace App\DocumentAutomation\Application\Query;

use App\_Shared\Application\Query\QueryHandlerInterface;
use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Application\ViewModelMapper\RuleConfigurationViewModelMapper;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;
use App\DocumentAutomation\Domain\Model\Repository\StaplingConfigRuleRepositoryInterface;

readonly class GetAllStaplingRuleConfigsQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private StaplingConfigRuleRepositoryInterface $repository,
    ) {
    }

    /**
     * @return list<RuleConfigurationViewModel>
     */
    public function __invoke(GetAllStaplingConfigsRuleQuery $query): array
    {
        return RuleConfigurationViewModelMapper::mapCollection($this->repository->listStaplingConfigurations());
    }
}