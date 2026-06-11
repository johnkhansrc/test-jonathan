<?php

namespace App\DocumentAutomation\Presentation\Input;

class StaplingConfigDTO
{
    /**
     * @param list<StaplingRuleDTO> $rules
     */
    public function __construct(
        public ?string $slug = null,
        public ?string $name = null,
        public array $rules = [],
    ) {
    }
}
