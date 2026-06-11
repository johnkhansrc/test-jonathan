<?php

namespace App\DocumentAutomation\Domain\Model\ValueObject;

enum DocumentRuleConfigurationType: string
{
    case SIGNATURE = 'SIGNATURE';
    case STAPLING = 'STAPLING';
}
