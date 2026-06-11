<?php

namespace App\DocumentAutomation\Application\Command;

use App\_Shared\Application\Command\CommandInterface;
use App\DocumentAutomation\Domain\Model\ValueObject\DocumentRuleConfigurationId;

readonly class DeleteSignatureConfigCommand implements CommandInterface
{
    public DocumentRuleConfigurationId $id;

    /**
     * @param numeric-string $id
     */
    public function __construct(
        string $id,
    ) {
        $this->id = DocumentRuleConfigurationId::fromInt((int) $id);
    }
}