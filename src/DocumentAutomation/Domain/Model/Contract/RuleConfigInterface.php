<?php

namespace App\DocumentAutomation\Domain\Model\Contract;

interface RuleConfigInterface
{
    /**
     * @return iterable<RuleInterface>
     */
    public function rules(): iterable;
}
