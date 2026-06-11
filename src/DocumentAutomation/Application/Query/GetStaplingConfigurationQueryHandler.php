<?php

namespace App\DocumentAutomation\Application\Query;

use App\_Shared\Application\Query\QueryHandlerInterface;
use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Application\ViewModelMapper\RuleConfigurationViewModelMapper;
use App\DocumentAutomation\Domain\Model\Repository\StaplingConfigRuleRepositoryInterface;

readonly class GetStaplingConfigurationQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private StaplingConfigRuleRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetStaplingConfigurationQuery $query): RuleConfigurationViewModel
    {
        return RuleConfigurationViewModelMapper::map(
            $this->repository->getStaplingConfiguration($query->id)
        );
    }
}