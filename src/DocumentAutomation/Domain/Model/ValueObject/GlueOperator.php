<?php

namespace App\DocumentAutomation\Domain\Model\ValueObject;

enum GlueOperator: string
{
    case AND = 'and';
    case OR = 'or';
}