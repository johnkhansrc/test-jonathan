<?php

namespace App\DocumentAutomation\Domain\Model\Repository;

use App\DocumentAutomation\Domain\Model\ValueObject\AutomationRuleId;

interface AutomationRuleIdProvider
{
    public function nextAutomationRuleId(): AutomationRuleId;
}