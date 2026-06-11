<?php

namespace App\DocumentAutomation\Application\ViewModel;

readonly class RuleConfigurationViewModel
{
    /**
     * @param list<RuleViewModel> $rules
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public array $rules = [],
    ) {
    }
}