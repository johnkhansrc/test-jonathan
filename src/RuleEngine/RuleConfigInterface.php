<?php

namespace App\RuleEngine;

interface RuleConfigInterface
{
    /**
     * @return iterable<RuleInterface>
     */
    public function getRules(): iterable;
}
