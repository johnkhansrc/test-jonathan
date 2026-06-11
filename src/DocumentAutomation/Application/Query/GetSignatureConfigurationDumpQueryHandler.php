<?php

namespace App\DocumentAutomation\Application\Query;

use App\_Shared\Application\Query\QueryHandlerInterface;
use App\DocumentAutomation\Domain\Invariants\Exceptions\SignatureConfigurationNotFoundException;
use App\DocumentAutomation\Domain\Model\Repository\SignatureConfigRuleRepositoryInterface;
use App\DocumentAutomation\Domain\Services\QueryGenerator\RuleConfigQueryGenerator;

readonly class GetSignatureConfigurationDumpQueryHandler implements QueryHandlerInterface
{
    public function __construct(
        private SignatureConfigRuleRepositoryInterface $repository,
        private RuleConfigQueryGenerator $configQueryGenerator,
    ) {
    }

    /**
     * @throws SignatureConfigurationNotFoundException
     */
    public function __invoke(GetSignatureConfigurationDumpQuery $query): string
    {
        $config = $this->repository->getSignatureConfiguration($query->id);


        if (null === $config) {
            throw new SignatureConfigurationNotFoundException();
        }

        return $this->configQueryGenerator->generate($config)->getQuery();
    }
}