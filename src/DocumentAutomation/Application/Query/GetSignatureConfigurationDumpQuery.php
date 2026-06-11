<?php

namespace App\DocumentAutomation\Application\Query;

use App\_Shared\Application\Query\QueryInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;

readonly class GetSignatureConfigurationDumpQuery implements QueryInterface
{
    public DocumentRuleConfigurationId $id;

    /**
     * @param numeric-string $id
     */
    public function __construct(
        string $id
    ) {
        $this->id = DocumentRuleConfigurationId::fromInt((int) $id);
    }
}