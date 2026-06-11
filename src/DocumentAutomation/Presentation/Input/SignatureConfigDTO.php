<?php

namespace App\DocumentAutomation\Presentation\Input;

class SignatureConfigDTO
{
    /**
     * @param list<SignatureRuleDTO> $rules
     */
    public function __construct(
        public ?string $slug = null,
        public ?string $name = null,
        public array $rules = [],
    ) {
    }
}